<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Services\Editorial\ArticleEditor;
use Illuminate\Console\Command;

class PublishScheduledArticles extends Command
{
    protected $signature = 'tagaroa:publish-scheduled {--limit=100 : Jumlah maksimum artikel per eksekusi}';

    protected $description = 'Menerbitkan artikel terjadwal yang telah mencapai waktu publikasi.';

    public function handle(ArticleEditor $editor): int
    {
        $articles = Article::query()
            ->where('status', 'scheduled')
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now())
            ->orderBy('scheduled_at')
            ->limit(max(1, (int) $this->option('limit')))
            ->get();

        foreach ($articles as $article) {
            $editor->publish($article);
            $this->line("Terbit: {$article->slug}");
        }

        $this->info("{$articles->count()} artikel terjadwal diproses.");

        return self::SUCCESS;
    }
}
