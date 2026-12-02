<?php

namespace App\Filament\Resources\OrganizationMeetings\Pages;

use App\Filament\Resources\OrganizationMeetings\OrganizationMeetingResource;
use App\Services\Organization\OrganizationOperations;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateOrganizationMeeting extends CreateRecord
{
    protected static string $resource = OrganizationMeetingResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return app(OrganizationOperations::class)->createMeeting($data, auth()->id());
    }
}
