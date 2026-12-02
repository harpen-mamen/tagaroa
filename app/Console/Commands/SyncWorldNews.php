<?php

namespace App\Console\Commands;

use App\Models\ExternalNewsSource;
use App\Services\ExternalNews\WorldNewsImporter;
use Illuminate\Console\Command;

class SyncWorldNews extends Command
{
    protected $signature = 'tagaroa:sync-world-news {--source=gdelt : Slug sumber yang ingin disinkronkan}';

    protected $description = 'Mengambil metadata berita dunia dari sumber yang dikonfigurasi.';

    public function handle(WorldNewsImporter $importer): int
    {
        if (! config('world_news.enabled')) {
            $this->warn('Sinkronisasi berita dunia dinonaktifkan.');

            return self::SUCCESS;
        }

        $source = ExternalNewsSource::where('slug', $this->option('source'))->where('is_active', true)->first();
        if (! $source) {
            $this->error('Sumber berita tidak ditemukan atau tidak aktif.');

            return self::FAILURE;
        }

        try {
            $count = $importer->sync($source);
            $this->info("{$count} berita baru masuk; data yang sudah ada diperbarui.");

            return self::SUCCESS;
        } catch (\Throwable $exception) {
            $this->error('Sinkronisasi gagal: '.$exception->getMessage());

            return self::FAILURE;
        }
    }
}
