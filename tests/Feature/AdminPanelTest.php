<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContentFormat;
use App\Models\User;
use App\Services\Editorial\ArticleEditor;
use Database\Seeders\EditorialTaxonomySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_panel_requires_an_explicit_admin_account(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $user = User::factory()->create(['is_admin' => false]);
        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_open_dashboard_and_core_resources(): void
    {
        $this->seed(EditorialTaxonomySeeder::class);
        $admin = User::factory()->create(['is_admin' => true]);

        $resources = ['academic-semesters', 'appointments', 'articles', 'categories', 'category-editor-assignments', 'content-formats', 'contributor-submissions', 'coverage-regions', 'editorial-plans', 'editorial-targets', 'media', 'positions', 'special-editions', 'tags', 'users', 'organization-periods', 'divisions', 'members', 'member-period-assignments', 'assignments', 'budget-periods', 'finance-categories', 'financial-transactions', 'inventory-categories', 'inventory-items', 'inventory-loans', 'work-programs', 'organization-activities', 'organization-meetings', 'organization-documents'];
        $paths = ['/admin'];
        foreach ($resources as $resource) {
            $paths[] = "/admin/{$resource}";
            if (! in_array($resource, ['categories', 'contributor-submissions'])) {
                $paths[] = "/admin/{$resource}/create";
            }
        }

        foreach ($paths as $path) {
            $this->actingAs($admin)->get($path)->assertOk();
        }
    }

    public function test_editorial_service_publishes_only_the_approved_revision(): void
    {
        $this->seed(EditorialTaxonomySeeder::class);
        $admin = User::factory()->create(['is_admin' => true]);
        $category = Category::where('slug', 'kampus')->firstOrFail();
        $format = ContentFormat::where('slug', 'berita')->firstOrFail();
        $data = [
            'category_id' => $category->id, 'content_format_id' => $format->id,
            'editorial_section' => 'berita',
            'slug' => 'uji-redaksi', 'title' => 'Judul Pertama', 'summary' => 'Ringkasan',
            'body' => 'Naskah pertama', 'content_kind' => 'journalistic',
        ];
        $editor = app(ArticleEditor::class);
        $article = $editor->createDraft($data, $admin->id);
        $this->assertDatabaseCount('article_revisions', 1);
        $this->get('/artikel/uji-redaksi')->assertNotFound();

        $editor->submitForReview($article->refresh());
        $editor->approve($article->refresh(), $admin->id);
        $editor->publish($article->refresh());
        $firstPublishedAt = $article->refresh()->first_published_at;
        $publishedRevisionId = $article->published_revision_id;
        $this->get('/artikel/uji-redaksi')->assertOk()->assertSee('Judul Pertama');

        $editor->saveDraft($article, [...$data, 'title' => 'Judul Rahasia', 'slug' => 'alamat-baru'], $admin->id);
        $this->assertSame($publishedRevisionId, $article->refresh()->published_revision_id);
        $this->assertSame('uji-redaksi', $article->slug);
        $this->get('/artikel/uji-redaksi')->assertOk()->assertSee('Judul Pertama')->assertDontSee('Judul Rahasia');
        $this->assertTrue($firstPublishedAt->equalTo($article->first_published_at));
    }
}
