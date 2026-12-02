<?php

namespace App\Filament\Resources\EditorialTargets\Pages;

use App\Filament\Resources\EditorialTargets\EditorialTargetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEditorialTargets extends ListRecords
{
    protected static string $resource = EditorialTargetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
