<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContentFormat;
use App\Models\Role;
use App\Models\User;
use App\Services\Editorial\ArticleEditor;
use Database\Seeders\EditorialTaxonomySeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditorialSchedulingTest extends TestCase
{
    use RefreshDatabase;

    public function test_approved_article_can_be_scheduled_and_published_by_scheduler(): void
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
            'slug' => 'artikel-terjadwal',
            'title' => 'Artikel Terjadwal',
            'body' => 'Isi artikel terjadwal.',
            'content_kind' => 'journalistic',
        ], $superAdmin->id);
        $editor->submitForReview($article->refresh(), $superAdmin->id);
        $editor->approve($article->refresh(), $pemred->id);
        $editor->schedule($article->refresh(), now()->addHour(), $pemred->id);

        $article->update(['scheduled_at' => now()->subMinute()]);
        $this->assertSame('scheduled', $article->refresh()->status);

        $this->artisan('tagaroa:publish-scheduled')->assertSuccessful();

        $this->assertSame('published', $article->refresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'article.scheduled', 'auditable_id' => $article->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'article.published', 'auditable_id' => $article->id]);
    }
}
