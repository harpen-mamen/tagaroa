<?php

namespace App\Filament\Resources\OrganizationActivities\Pages;

use App\Filament\Resources\OrganizationActivities\OrganizationActivityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrganizationActivities extends ListRecords
{
    protected static string $resource = OrganizationActivityResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
