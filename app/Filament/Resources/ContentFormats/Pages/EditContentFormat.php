<?php

namespace App\Filament\Resources\ContentFormats\Pages;

use App\Filament\Resources\ContentFormats\ContentFormatResource;
use Filament\Resources\Pages\EditRecord;

class EditContentFormat extends EditRecord
{
    protected static string $resource = ContentFormatResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
