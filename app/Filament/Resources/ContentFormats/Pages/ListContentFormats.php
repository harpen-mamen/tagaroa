<?php

namespace App\Filament\Resources\ContentFormats\Pages;

use App\Filament\Resources\ContentFormats\ContentFormatResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListContentFormats extends ListRecords
{
    protected static string $resource = ContentFormatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
