<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListArticles extends ListRecords
{
    protected static string $resource = ArticleResource::class;

    protected ?string $heading = 'Berita dan tulisan';

    protected ?string $subheading = 'Buat draf untuk semua rubrik, unggah foto, lalu kirim naskah untuk ditinjau redaksi.';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
