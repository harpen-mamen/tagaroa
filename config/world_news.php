<?php

return [
    'enabled' => (bool) env('WORLD_NEWS_AUTO_SYNC', true),
    'auto_publish_metadata' => (bool) env('WORLD_NEWS_AUTO_PUBLISH_METADATA', true),
    // Hanya menyimpan URL thumbnail yang diberikan feed; file tidak diunduh atau di-host ulang.
    'remote_images' => (bool) env('WORLD_NEWS_REMOTE_IMAGES', true),
    'max_records' => (int) env('WORLD_NEWS_MAX_RECORDS', 30),
    'timespan' => env('WORLD_NEWS_TIMESPAN', '24h'),
    'query' => env('WORLD_NEWS_QUERY', '(international OR global OR world)'),
    'endpoint' => env('WORLD_NEWS_ENDPOINT', 'https://api.gdeltproject.org/api/v2/doc/doc'),
];
