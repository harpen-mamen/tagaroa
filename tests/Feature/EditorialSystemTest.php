<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleRevision;
use App\Models\Category;
use App\Models\ContentFormat;
use App\Models\Tag;
use Database\Seeders\EditorialTaxonomySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditorialSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_is_idempotent_and_has_exactly_five_official_categories(): void
    {
        $this->seed(EditorialTaxonomySeeder::class);
        $this->seed(EditorialTaxonomySeeder::class);
        $this->assertSame(['kampus', 'nusa-utara', 'suara', 'sosok', 'lensa'], Category::orderBy('display_order')->pluck('slug')->all());
        $this->assertDatabaseCount('categories', 5);
    }

    public function test_public_category_only_shows_published_revision(): void
    {
        $this->seed(EditorialTaxonomySeeder::class);
        $category = Category::whereSlug('kampus')->first();
        $format = ContentFormat::whereSlug('berita')->first();
        $published = Article::create(['category_id' => $category->id, 'slug' => 'terbit', 'status' => 'published', 'first_published_at' => now()]);
        $old = ArticleRevision::create(['article_id' => $published->id, 'content_format_id' => $format->id, 'version' => 1, 'title' => 'Judul Publik', 'body' => 'Isi', 'created_by' => null]);
        $draft = ArticleRevision::create(['article_id' => $published->id, 'content_format_id' => $format->id, 'version' => 2, 'title' => 'Rahasia Revisi', 'body' => 'Isi', 'created_by' => null]);
        $published->update(['published_revision_id' => $old->id, 'working_revision_id' => $draft->id]);
        Article::create(['category_id' => $category->id, 'slug' => 'draf', 'status' => 'draft']);
        $this->get('/rubrik/kampus')->assertOk()->assertSee('Judul Publik')->assertDontSee('Rahasia Revisi')->assertDontSee('/artikel/draf');
    }

    public function test_submission_is_stored_privately_and_not_published(): void
    {
        $this->seed(EditorialTaxonomySeeder::class);
        $format = ContentFormat::whereSlug('opini')->first();
        $this->post('/kirim-tulisan', ['content_format_id' => $format->id, 'contributor_name' => 'Mahasiswa', 'contributor_email' => 'privat@example.test', 'title' => 'Gagasan Kampus', 'body' => str_repeat('Tulisan mahasiswa. ', 20), 'consent' => '1'])->assertSessionHas('success');
        $this->assertDatabaseHas('contributor_submissions', ['contributor_email' => 'privat@example.test', 'status' => 'received']);
        $this->assertDatabaseCount('articles', 0);
        $this->get('/')->assertDontSee('privat@example.test');
    }

    public function test_every_editorial_section_has_a_page_and_only_shows_matching_published_content(): void
    {
        $this->seed(EditorialTaxonomySeeder::class);

        foreach (config('editorial_sections') as $categorySlug => $sections) {
            $categoryResponse = $this->get("/rubrik/$categorySlug")->assertOk();
            foreach ($sections as $section) {
                $categoryResponse->assertSee($section['name']);
                $this->get("/rubrik/$categorySlug/{$section['slug']}")->assertOk()->assertSee($section['description']);
            }
        }

        $category = Category::whereSlug('nusa-utara')->firstOrFail();
        $format = ContentFormat::whereSlug('berita')->firstOrFail();
        $article = Article::create(['category_id' => $category->id, 'slug' => 'liputan-wisata', 'status' => 'published', 'first_published_at' => now()]);
        $revision = ArticleRevision::create(['article_id' => $article->id, 'content_format_id' => $format->id, 'version' => 1, 'title' => 'Liputan Wisata Terbit']);
        $article->update(['published_revision_id' => $revision->id, 'working_revision_id' => $revision->id]);
        $article->tags()->attach(Tag::whereSlug('wisata')->firstOrFail());

        $this->get('/rubrik/nusa-utara/wisata')->assertSee('Liputan Wisata Terbit');
        $this->get('/rubrik/nusa-utara/seni-budaya')->assertDontSee('Liputan Wisata Terbit');
        $this->get('/rubrik/sosok/profil-mahasiswa')->assertDontSee('Liputan Wisata Terbit');
        $this->get('/rubrik/nusa-utara/tidak-ada')->assertNotFound();
    }
}
