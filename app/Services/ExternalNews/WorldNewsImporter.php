<?php

namespace App\Services\ExternalNews;

use App\Models\ExternalNewsSource;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class WorldNewsImporter
{
    public function sync(ExternalNewsSource $source): int
    {
        try {
            $response = Http::acceptJson()->timeout(20)->retry(2, 300)->get($source->endpoint, [
                'query' => $source->query ?: config('world_news.query'),
                'mode' => 'artlist',
                'format' => 'json',
                'maxrecords' => config('world_news.max_records'),
                'timespan' => config('world_news.timespan'),
                'sort' => 'datedesc',
            ])->throw();
            $articles = $response->json('articles', []);
            $count = 0;

            foreach ($articles as $article) {
                $url = trim((string) ($article['url'] ?? ''));
                $title = trim((string) ($article['title'] ?? ''));
                if ($url === '' || $title === '' || ! filter_var($url, FILTER_VALIDATE_URL)) {
                    continue;
                }

                $publishedAt = $this->parseDate($article['seendate'] ?? null);
                $imageUrl = $this->imageUrl($article['socialimage'] ?? $article['image_url'] ?? null);
                $item = $source->items()->updateOrCreate(
                    ['canonical_url' => $url],
                    [
                        'external_id' => sha1($url),
                        'title' => Str::limit($title, 500, ''),
                        'excerpt' => null,
                        'source_name' => $article['domain'] ?? $source->name,
                        'source_domain' => $article['domain'] ?? null,
                        'image_url' => $imageUrl,
                        'language' => $article['language'] ?? null,
                        'source_country' => $article['sourcecountry'] ?? null,
                        'rights_mode' => 'metadata_link_only',
                        'status' => config('world_news.auto_publish_metadata') ? 'visible' : 'pending',
                        'published_at' => $publishedAt,
                        'discovered_at' => now(),
                        'metadata' => collect($article)->only(['url_mobile', 'seendate', 'domain', 'language', 'sourcecountry', 'socialimage'])->all(),
                    ],
                );
                $count += (int) $item->wasRecentlyCreated;
            }

            $source->update(['last_synced_at' => now(), 'last_error' => null]);

            return $count;
        } catch (Throwable $exception) {
            $source->update(['last_error' => Str::limit($exception->getMessage(), 1000)]);
            throw $exception;
        }
    }

    private function parseDate(?string $date): ?string
    {
        if (! $date) {
            return null;
        }

        try {
            $digits = preg_replace('/\D/', '', $date);

            return now()->createFromFormat('YmdHis', substr($digits, 0, 14))?->toDateTimeString();
        } catch (Throwable) {
            return null;
        }
    }

    private function imageUrl(?string $url): ?string
    {
        if (! config('world_news.remote_images') || blank($url) || ! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        return in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true)
            ? Str::limit($url, 2000, '')
            : null;
    }
}
