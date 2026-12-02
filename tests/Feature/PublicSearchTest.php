<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContentFormat;
use App\Models\User;
use App\Services\Editorial\ArticleEditor;
use Database\Seeders\EditorialTaxonomySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_search_returns_only_published_matching_articles(): void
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
            'slug' => 'berita-beasiswa-kampus',
            'title' => 'Beasiswa Kampus Dibuka',
            'summary' => 'Informasi beasiswa untuk mahasiswa.',
            'body' => 'Syarat dan jadwal pendaftaran beasiswa.',
            'content_kind' => 'journalistic',
        ], $admin->id);
        $editor->submitForReview($article->refresh(), $admin->id);
        $editor->approve($article->refresh(), $admin->id);
        $editor->publish($article->refresh(), $admin->id);

        $this->get(route('search', ['q' => 'beasiswa']))
            ->assertOk()
            ->assertSee('Beasiswa Kampus Dibuka')
            ->assertSee('Cari tulisan');
        $this->get(route('search', ['q' => 'kata-yang-tidak-ada']))
            ->assertOk()
            ->assertSee('Belum ada tulisan yang cocok');
        $this->get(route('search'))
            ->assertOk()
            ->assertSee('Masukkan kata kunci untuk mulai mencari');
    }
}
