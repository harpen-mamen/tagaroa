<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleStatusHistory;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\ContentFormat;
use App\Models\User;
use App\Services\Editorial\ArticleEditor;
use Database\Seeders\EditorialTaxonomySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditorialAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_editorial_actions_create_audit_and_status_history(): void
    {
        $this->seed(EditorialTaxonomySeeder::class);
        $admin = User::factory()->create(['is_admin' => true, 'role' => 'super_admin']);
        $category = Category::where('slug', 'kampus')->firstOrFail();
        $format = ContentFormat::where('slug', 'berita')->firstOrFail();
        $editor = app(ArticleEditor::class);

        $article = $editor->createDraft([
            'category_id' => $category->id,
            'content_format_id' => $format->id,
            'editorial_section' => 'berita',
            'slug' => 'audit-test',
            'title' => 'Audit test',
            'body' => 'Naskah audit test',
            'content_kind' => 'journalistic',
        ], $admin->id);
        $editor->submitForReview($article->refresh(), $admin->id);
        $editor->approve($article->refresh(), $admin->id);
        $editor->publish($article->refresh(), $admin->id);

        $this->assertSame(4, AuditLog::where('auditable_type', Article::class)->count());
        $this->assertSame(['draft', 'in_review', 'approved', 'published'], ArticleStatusHistory::where('article_id', $article->id)->pluck('to_status')->all());
        $this->assertDatabaseHas('audit_logs', ['action' => 'article.published', 'auditable_id' => $article->id]);
    }
}
