<?php

namespace App\Filament\Resources\EditorialPlans\Pages;

use App\Filament\Resources\EditorialPlans\EditorialPlanResource;
use Filament\Resources\Pages\EditRecord;

class EditEditorialPlan extends EditRecord
{
    protected static string $resource = EditorialPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
