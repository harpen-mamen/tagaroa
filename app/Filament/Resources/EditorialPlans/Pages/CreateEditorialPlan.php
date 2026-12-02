<?php

namespace App\Filament\Resources\EditorialPlans\Pages;

use App\Filament\Resources\EditorialPlans\EditorialPlanResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEditorialPlan extends CreateRecord
{
    protected static string $resource = EditorialPlanResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();

        return $data;
    }
}
