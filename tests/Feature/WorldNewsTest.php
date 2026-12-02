<?php

namespace Tests\Feature;

use App\Models\ExternalNewsSource;
use App\Services\ExternalNews\WorldNewsImporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WorldNewsTest extends TestCase
{
    use RefreshDatabase;

    public function test_world_news_importer_stores_metadata_only_and_deduplicates_by_url(): void
    {
        $source = ExternalNewsSource::create([
            'name' => 'GDELT Test',
            'slug' => 'gdelt-test',
            'provider' => 'gdelt_doc_api',
            'endpoint' => 'https://api.gdeltproject.org/api/v2/doc/doc',
            'query' => '(international)',
            'is_active' => true,
        ]);
        Http::fake([
            'api.gdeltproject.org/*' => Http::response([
                'articles' => [[
                    'url' => 'https://example.com/world/story-1',
                    'title' => 'World story one',
                    'domain' => 'example.com',
                    'language' => 'English',
                    'sourcecountry' => 'US',
                    'seendate' => '20261112T120000Z',
                    'socialimage' => 'https://example.com/images/story-1.jpg',
                ]],
            ]),
        ]);

        $importer = app(WorldNewsImporter::class);
        $this->assertSame(1, $importer->sync($source));
        $this->assertSame(0, $importer->sync($source));
        $this->assertDatabaseHas('external_news_items', [
            'title' => 'World story one',
            'rights_mode' => 'metadata_link_only',
            'status' => 'visible',
        ]);
        $this->assertDatabaseHas('external_news_items', ['image_url' => 'https://example.com/images/story-1.jpg']);
    }

    public function test_world_page_shows_external_items_as_source_links(): void
    {
        $source = ExternalNewsSource::create([
            'name' => 'AP Test',
            'slug' => 'ap-test',
            'provider' => 'manual_metadata',
            'endpoint' => 'https://apnews.com',
            'is_active' => true,
        ]);
        $source->items()->create([
            'title' => 'External headline only',
            'source_name' => 'Associated Press',
            'source_domain' => 'apnews.com',
            'canonical_url' => 'https://apnews.com/example',
            'image_url' => 'https://apnews.com/example.jpg',
            'rights_mode' => 'metadata_link_only',
            'status' => 'visible',
            'discovered_at' => now(),
        ]);

        $this->get(route('world'))
            ->assertOk()
            ->assertSee('External headline only')
            ->assertSee('https://apnews.com/example', false)
            ->assertSee('images/hero-tagaroa-editorial.png', false)
            ->assertSee('Berita Dunia');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('href="'.route('world').'"', false)
            ->assertSee('images/hero-tagaroa-editorial.png', false);
    }
}
