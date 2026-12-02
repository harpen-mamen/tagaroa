<?php

namespace Database\Seeders;

use App\Models\ExternalNewsSource;
use Illuminate\Database\Seeder;

class ExternalNewsSeeder extends Seeder
{
    public function run(): void
    {
        ExternalNewsSource::updateOrCreate(
            ['slug' => 'gdelt'],
            [
                'name' => 'GDELT World News Discovery',
                'provider' => 'gdelt_doc_api',
                'endpoint' => config('world_news.endpoint'),
                'query' => config('world_news.query'),
                'is_active' => true,
            ],
        );
    }
}
