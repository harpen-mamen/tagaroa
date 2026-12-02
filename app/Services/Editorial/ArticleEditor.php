<?php

namespace App\Services\Editorial;

use App\Models\Article;
use App\Models\ArticleCorrection;
use App\Models\ArticleRevision;
use App\Models\Category;
use App\Models\ContentFormat;
use App\Models\Media;
use App\Models\Tag;
use App\Models\User;
use App\Services\Audit\AuditLogger;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ArticleEditor
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
    ) {}

    public function createDraft(array $data, ?int $userId = null): Article
    {
        $this->authorizeEditorialPermission($userId, 'editorial.article.create');
        $this->authorizeCategory((int) $data['category_id'], $userId);
        $data = $this->applyEditorialSection($data);

        return DB::transaction(function () use ($data, $userId) {
            $article = Article::create([
                'category_id' => $data['category_id'],
                'slug' => $data['slug'],
                'content_kind' => $data['content_kind'],
                'status' => 'draft',
            ]);
            $revision = $this->createRevision($article, $data, $userId, 1);
            $article->update(['working_revision_id' => $revision->id]);
            $article->tags()->sync($data['tag_ids'] ?? []);
            $this->recordStatusChange($article, null, 'draft', $userId);
            $this->auditLogger->record($userId, 'article.created', $article, after: [
                'status' => 'draft',
                'category_id' => $article->category_id,
                'working_revision_id' => $revision->id,
            ]);

            return $article;
        });
    }

    public function saveDraft(Article $article, array $data, ?int $userId = null): Article
    {
        $this->authorizeEditorialPermission($userId, 'editorial.article.update');
        $this->authorizeCategory((int) $data['category_id'], $userId);
        $data = $this->applyEditorialSection($data);

        return DB::transaction(function () use ($article, $data, $userId) {
            $article = Article::lockForUpdate()->findOrFail($article->id);
            $before = [
                'status' => $article->status,
                'category_id' => $article->category_id,
                'working_revision_id' => $article->working_revision_id,
            ];
            $version = ((int) $article->revisions()->max('version')) + 1;
            $revision = $this->createRevision($article, $data, $userId, $version);
            $wasPublished = $article->status === 'published';
            $article->update([
                'category_id' => $wasPublished ? $article->category_id : $data['category_id'],
                'slug' => $wasPublished ? $article->slug : $data['slug'],
                'content_kind' => $data['content_kind'],
                'working_revision_id' => $revision->id,
                'status' => $wasPublished ? 'published' : 'draft',
            ]);
            $article->tags()->sync($data['tag_ids'] ?? []);
            $this->recordStatusChange($article, $before['status'], $article->status, $userId);
            $this->auditLogger->record($userId, 'article.draft_saved', $article, before: $before, after: [
                'status' => $article->status,
                'category_id' => $article->category_id,
                'working_revision_id' => $revision->id,
            ]);

            return $article;
        });
    }

    public function submitForReview(Article $article, ?int $userId = null): void
    {
        $this->authorizeEditorialPermission($userId, 'editorial.article.submit');
        $this->authorizeArticle($article, $userId);

        if (! $article->working_revision_id) {
            throw ValidationException::withMessages(['revision' => 'Naskah belum memiliki revisi kerja.']);
        }

        if ($article->status !== 'published') {
            $beforeStatus = $article->status;
            $article->update(['status' => 'in_review']);
            $this->recordStatusChange($article, $beforeStatus, 'in_review', $userId);
            $this->auditLogger->record($userId, 'article.submitted_for_review', $article, before: ['status' => $beforeStatus], after: ['status' => 'in_review']);
        }
    }

    public function approve(Article $article, ?int $userId = null): void
    {
        $this->authorizeEditorialPermission($userId, 'editorial.article.approve');
        $this->authorizeArticle($article, $userId);
        $revision = $article->workingRevision()->firstOrFail();
        app(RevisionValidator::class)->validateForReview($revision);
        if ($article->status !== 'in_review' && $article->status !== 'published') {
            throw ValidationException::withMessages(['status' => 'Kirim naskah untuk pemeriksaan sebelum persetujuan.']);
        }

        DB::transaction(function () use ($article, $revision, $userId) {
            $revision->update(['approved_at' => now(), 'approved_by' => $userId]);
            $beforeStatus = $article->status;
            if ($article->status !== 'published') {
                $article->update(['status' => 'approved']);
            }
            $this->recordStatusChange($article, $beforeStatus, $article->status, $userId);
            $this->auditLogger->record($userId, 'article.revision_approved', $article, after: [
                'status' => $article->status,
                'revision_id' => $revision->id,
                'approved_by' => $userId,
            ]);
        });
    }

    public function publish(Article $article, ?int $userId = null): void
    {
        $this->authorizeEditorialPermission($userId, 'editorial.article.publish');
        $this->authorizeArticle($article, $userId);

        DB::transaction(function () use ($article, $userId) {
            $article = Article::lockForUpdate()->findOrFail($article->id);
            $revision = $article->workingRevision()->firstOrFail();
            if (! $revision->approved_at) {
                throw ValidationException::withMessages(['revision' => 'Revisi kerja belum disetujui.']);
            }

            if ($revision->approved_by && ! User::findOrFail($revision->approved_by)->hasPermissionTo('editorial.article.approve')) {
                throw new AuthorizationException('Artikel harus disetujui oleh Pemimpin Redaksi atau Super Admin.');
            }

            app(RevisionValidator::class)->validateForReview($revision);
            $beforeStatus = $article->status;
            $article->update([
                'category_id' => $revision->category_id ?? $article->category_id,
                'published_revision_id' => $revision->id,
                'first_published_at' => $article->first_published_at ?? now(),
                'status' => 'published',
                'scheduled_at' => null,
            ]);
            $this->recordStatusChange($article, $beforeStatus, 'published', $userId);
            $this->auditLogger->record($userId, 'article.published', $article, after: [
                'status' => 'published',
                'revision_id' => $revision->id,
                'published_at' => $article->first_published_at?->toISOString(),
            ]);
        });
    }

    public function schedule(Article $article, string|\DateTimeInterface $scheduledAt, ?int $userId = null): void
    {
        $this->authorizeEditorialPermission($userId, 'editorial.article.publish');
        $this->authorizeArticle($article, $userId);
        $scheduledAt = CarbonImmutable::parse($scheduledAt);

        if ($scheduledAt->isPast()) {
            throw ValidationException::withMessages(['scheduled_at' => 'Waktu terbit terjadwal harus berada di masa depan.']);
        }

        $revision = $article->workingRevision()->firstOrFail();
        if ($article->status !== 'approved' || ! $revision->approved_at) {
            throw ValidationException::withMessages(['status' => 'Hanya revisi yang sudah disetujui Pemimpin Redaksi yang dapat dijadwalkan.']);
        }

        $beforeStatus = $article->status;
        $article->update(['status' => 'scheduled', 'scheduled_at' => $scheduledAt]);
        $this->recordStatusChange($article, $beforeStatus, 'scheduled', $userId);
        $this->auditLogger->record($userId, 'article.scheduled', $article, before: ['status' => $beforeStatus], after: [
            'status' => 'scheduled',
            'scheduled_at' => $scheduledAt->toISOString(),
            'revision_id' => $revision->id,
        ]);
    }

    public function withdraw(Article $article, ?int $userId = null): void
    {
        $this->authorizeEditorialPermission($userId, 'editorial.article.withdraw');
        $this->authorizeArticle($article, $userId);

        if ($article->status !== 'published') {
            throw ValidationException::withMessages(['status' => 'Hanya artikel terbit yang dapat ditarik.']);
        }

        $beforeStatus = $article->status;
        $article->update(['status' => 'withdrawn']);
        $this->recordStatusChange($article, $beforeStatus, 'withdrawn', $userId);
        $this->auditLogger->record($userId, 'article.withdrawn', $article, before: ['status' => $beforeStatus], after: ['status' => 'withdrawn']);
    }

    public function addCorrection(Article $article, array $data, int $userId): ArticleCorrection
    {
        $this->authorizeEditorialPermission($userId, 'editorial.article.correct');
        $this->authorizeArticle($article, $userId);

        if ($article->status !== 'published') {
            throw ValidationException::withMessages(['status' => 'Koreksi publik hanya dapat ditambahkan pada artikel terbit.']);
        }
        if (blank($data['note'] ?? null)) {
            throw ValidationException::withMessages(['note' => 'Catatan koreksi wajib diisi.']);
        }

        $correction = $article->corrections()->create([
            'correction_type' => $data['correction_type'] ?? 'minor',
            'note' => $data['note'],
            'corrected_by' => $userId,
            'published_at' => now(),
        ]);
        $this->auditLogger->record($userId, 'article.correction_published', $correction, after: [
            'article_id' => $article->id,
            'correction_type' => $correction->correction_type,
        ]);

        return $correction;
    }

    private function createRevision(Article $article, array $data, ?int $userId, int $version): ArticleRevision
    {
        $revision = $article->revisions()->create([
            'category_id' => $data['category_id'],
            'content_format_id' => $data['content_format_id'],
            'version' => $version,
            'title' => $data['title'],
            'summary' => $data['summary'] ?? null,
            'body' => $data['body'] ?? null,
            'video_url' => $data['video_url'] ?? null,
            'data_sources' => $data['data_sources'] ?? null,
            'created_by' => $userId,
        ]);

        foreach (array_values($data['visuals'] ?? []) as $order => $visual) {
            $mediaId = $visual['media_id'] ?? null;
            if (! empty($visual['local_photo'])) {
                $media = Media::create([
                    'disk' => 'public',
                    'path' => $visual['local_photo'],
                    'original_name' => basename($visual['local_photo']),
                ]);
                $mediaId = $media->id;
            }
            if (! $mediaId) {
                continue;
            }
            if (empty($visual['local_photo'])) {
                $this->authorizeMedia((int) $mediaId, $userId);
            }
            $revision->media()->attach($mediaId, [
                'display_order' => $order,
                'caption' => $visual['caption'] ?? null,
                'credit' => $visual['credit'] ?? null,
                'alt_text' => $visual['alt_text'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $revision;
    }

    private function authorizeCategory(int $categoryId, ?int $userId): void
    {
        if ($userId !== null && ! User::findOrFail($userId)->canManageCategory($categoryId)) {
            throw new AuthorizationException('Akun ini tidak memiliki akses ke rubrik tersebut.');
        }
    }

    private function authorizeEditorialPermission(?int $userId, string $permission): void
    {
        if ($userId === null && app()->runningInConsole()) {
            return;
        }

        if ($userId === null || ! User::findOrFail($userId)->hasPermissionTo($permission)) {
            throw new AuthorizationException('Akun ini tidak memiliki kewenangan untuk aksi editorial tersebut.');
        }
    }

    private function applyEditorialSection(array $data): array
    {
        $category = Category::findOrFail($data['category_id']);
        $sections = collect(config('editorial_sections.'.$category->slug, []));
        $sectionSlug = $data['editorial_section'] ?? null;
        $section = $sectionSlug
            ? $sections->firstWhere('slug', $sectionSlug)
            : $this->inferEditorialSection($sections, $data);
        if (! $section) {
            throw ValidationException::withMessages(['editorial_section' => 'Pilih subrubrik yang tersedia untuk rubrik ini.']);
        }

        $formatSlug = $section['format'] ?? 'profil';
        $formatId = ContentFormat::where('slug', $formatSlug)->where('is_active', true)->value('id');
        if (! $formatId) {
            throw ValidationException::withMessages(['editorial_section' => 'Format konten untuk subrubrik ini belum tersedia.']);
        }
        $data['content_format_id'] = $formatId;
        if (isset($section['tag'])) {
            $tagId = Tag::where('slug', $section['tag'])->value('id');
            if (! $tagId) {
                throw ValidationException::withMessages(['editorial_section' => 'Tag subrubrik ini belum tersedia.']);
            }
            $data['tag_ids'] = [$tagId];
        } else {
            $data['tag_ids'] = [];
        }

        return $data;
    }

    private function inferEditorialSection($sections, array $data): ?array
    {
        $formatSlug = ! empty($data['content_format_id'])
            ? ContentFormat::whereKey($data['content_format_id'])->value('slug')
            : null;
        $tagIds = collect($data['tag_ids'] ?? [])->map(fn ($id) => (int) $id);

        return $sections->first(function (array $section) use ($formatSlug, $tagIds) {
            if (isset($section['format']) && $section['format'] === $formatSlug) {
                return true;
            }

            return isset($section['tag']) && $tagIds->contains(
                fn (int $tagId) => Tag::whereKey($tagId)->where('slug', $section['tag'])->exists(),
            );
        });
    }

    private function recordStatusChange(Article $article, ?string $from, string $to, ?int $userId): void
    {
        if ($from === $to) {
            return;
        }

        $article->statusHistories()->create([
            'from_status' => $from,
            'to_status' => $to,
            'changed_by' => $userId,
        ]);
    }

    private function authorizeMedia(int $mediaId, ?int $userId): void
    {
        if ($userId === null || User::findOrFail($userId)->isSuperAdmin()) {
            return;
        }

        $allowed = Media::query()
            ->whereKey($mediaId)
            ->where('disk', 'public')
            ->whereIn('media.id', ArticleRevision::query()
                ->join('article_revision_media', 'article_revisions.id', '=', 'article_revision_media.revision_id')
                ->join('articles', 'articles.id', '=', 'article_revisions.article_id')
                ->whereIn('articles.category_id', User::findOrFail($userId)->accessibleCategoryIds())
                ->select('article_revision_media.media_id'))
            ->exists();

        if (! $allowed) {
            throw new AuthorizationException('Akun ini tidak memiliki akses ke media tersebut.');
        }
    }

    private function authorizeArticle(Article $article, ?int $userId): void
    {
        $this->authorizeCategory((int) $article->category_id, $userId);
    }
}
