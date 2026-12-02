<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContentFormat;
use App\Models\Role;
use App\Models\User;
use App\Services\Editorial\ArticleEditor;
use Database\Seeders\EditorialTaxonomySeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditorialCorrectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_authorized_editorial_leader_can_publish_public_correction(): void
    {
        $this->seed([RbacSeeder::class, EditorialTaxonomySeeder::class]);
        $superAdmin = User::factory()->create(['is_admin' => true, 'role' => 'super_admin']);
        $pemred = User::factory()->create(['is_admin' => false, 'role' => 'staff']);
        $rubricAdmin = User::factory()->create(['is_admin' => true, 'role' => 'rubric_admin']);
        Role::where('slug', 'pemimpin_redaksi')->firstOrFail()->users()->attach($pemred);
        $category = Category::where('slug', 'kampus')->firstOrFail();
        $format = ContentFormat::where('slug', 'berita')->firstOrFail();
        $editor = app(ArticleEditor::class);
        $article = $editor->createDraft([
            'category_id' => $category->id,
            'content_format_id' => $format->id,
            'editorial_section' => 'berita',
            'slug' => 'artikel-koreksi',
            'title' => 'Artikel Koreksi',
            'body' => 'Isi artikel yang telah terbit.',
            'content_kind' => 'journalistic',
        ], $superAdmin->id);
        $editor->submitForReview($article->refresh(), $superAdmin->id);
        $editor->approve($article->refresh(), $pemred->id);
        $editor->publish($article->refresh(), $pemred->id);

        $this->expectException(AuthorizationException::class);
        $editor->addCorrection($article->refresh(), ['note' => 'Koreksi tidak sah.'], $rubricAdmin->id);
    }

    public function test_public_correction_is_visible_without_replacing_published_revision(): void
    {
        $this->seed([RbacSeeder::class, EditorialTaxonomySeeder::class]);
        $superAdmin = User::factory()->create(['is_admin' => true, 'role' => 'super_admin']);
        $pemred = User::factory()->create(['is_admin' => false, 'role' => 'staff']);
        Role::where('slug', 'pemimpin_redaksi')->firstOrFail()->users()->attach($pemred);
        $category = Category::where('slug', 'kampus')->firstOrFail();
        $format = ContentFormat::where('slug', 'berita')->firstOrFail();
        $editor = app(ArticleEditor::class);
        $article = $editor->createDraft([
            'category_id' => $category->id,
            'content_format_id' => $format->id,
            'editorial_section' => 'berita',
            'slug' => 'artikel-koreksi-publik',
            'title' => 'Artikel Koreksi Publik',
            'body' => 'Isi artikel yang tetap tersimpan sebagai revisi terbit.',
            'content_kind' => 'journalistic',
        ], $superAdmin->id);
        $editor->submitForReview($article->refresh(), $superAdmin->id);
        $editor->approve($article->refresh(), $pemred->id);
        $editor->publish($article->refresh(), $pemred->id);
        $publishedRevisionId = $article->refresh()->published_revision_id;
        $correction = $editor->addCorrection($article->refresh(), ['correction_type' => 'major', 'note' => 'Nama narasumber telah diperbaiki.'], $pemred->id);

        $this->get('/artikel/artikel-koreksi-publik')->assertOk()->assertSee('Nama narasumber telah diperbaiki.');
        $this->assertSame($publishedRevisionId, $article->refresh()->published_revision_id);
        $this->assertDatabaseHas('audit_logs', ['action' => 'article.correction_published', 'auditable_id' => $correction->id]);
    }
}
