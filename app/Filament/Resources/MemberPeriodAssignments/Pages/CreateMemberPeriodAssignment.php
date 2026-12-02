<?php

namespace App\Filament\Resources\MemberPeriodAssignments\Pages;

use App\Filament\Resources\MemberPeriodAssignments\MemberPeriodAssignmentResource;
use App\Services\Organization\MemberAssignmentValidator;
use Filament\Resources\Pages\CreateRecord;

class CreateMemberPeriodAssignment extends CreateRecord
{
    protected static string $resource = MemberPeriodAssignmentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        app(MemberAssignmentValidator::class)->validate($data['organization_period_id'], $data['starts_at'], $data['ends_at'] ?? null);
        $data['assigned_by'] = auth()->id();

        return $data;
    }
}
