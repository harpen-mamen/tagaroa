<?php

namespace Tests\Feature;

use Database\Seeders\EditorialTaxonomySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_expose_canonical_metadata_and_sitemap(): void
    {
        $this->seed(EditorialTaxonomySeeder::class);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('name="description"', false)
            ->assertSee('rel="canonical"', false)
            ->assertSee('property="og:title"', false);
        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('<urlset', false)
            ->assertSee(route('home'), false);
    }
}
