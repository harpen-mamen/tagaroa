<?php

namespace App\Filament\Resources\MemberPeriodAssignments\Pages;

use App\Filament\Resources\MemberPeriodAssignments\MemberPeriodAssignmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMemberPeriodAssignments extends ListRecords
{
    protected static string $resource = MemberPeriodAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
