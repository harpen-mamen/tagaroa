<?php

namespace App\Filament\Resources\EditorialPlans\Pages;

use App\Filament\Resources\EditorialPlans\EditorialPlanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEditorialPlans extends ListRecords
{
    protected static string $resource = EditorialPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
