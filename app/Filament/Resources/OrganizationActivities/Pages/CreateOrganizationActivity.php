<?php

namespace App\Filament\Resources\OrganizationActivities\Pages;

use App\Filament\Resources\OrganizationActivities\OrganizationActivityResource;
use App\Services\Organization\OrganizationOperations;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateOrganizationActivity extends CreateRecord
{
    protected static string $resource = OrganizationActivityResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return app(OrganizationOperations::class)->createActivity($data, auth()->id());
    }
}
