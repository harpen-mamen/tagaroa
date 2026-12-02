<?php

namespace App\Filament\Resources\MemberPeriodAssignments\Pages;

use App\Filament\Resources\MemberPeriodAssignments\MemberPeriodAssignmentResource;
use App\Services\Organization\MemberAssignmentValidator;
use Filament\Resources\Pages\EditRecord;

class EditMemberPeriodAssignment extends EditRecord
{
    protected static string $resource = MemberPeriodAssignmentResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        app(MemberAssignmentValidator::class)->validate($data['organization_period_id'], $data['starts_at'], $data['ends_at'] ?? null);

        return $data;
    }
}
