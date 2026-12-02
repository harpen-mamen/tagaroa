<?php

namespace App\Filament\Resources\SpecialEditions\Pages;

use App\Filament\Resources\SpecialEditions\SpecialEditionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSpecialEditions extends ListRecords
{
    protected static string $resource = SpecialEditionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
