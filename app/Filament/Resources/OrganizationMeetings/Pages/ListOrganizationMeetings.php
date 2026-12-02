<?php

namespace App\Filament\Resources\OrganizationMeetings\Pages;

use App\Filament\Resources\OrganizationMeetings\OrganizationMeetingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrganizationMeetings extends ListRecords
{
    protected static string $resource = OrganizationMeetingResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
