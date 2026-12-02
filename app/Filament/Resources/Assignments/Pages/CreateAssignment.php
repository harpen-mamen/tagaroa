<?php

namespace App\Filament\Resources\Assignments\Pages;

use App\Filament\Resources\Assignments\AssignmentResource;
use App\Services\Newsroom\AssignmentWorkflow;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateAssignment extends CreateRecord
{
    protected static string $resource = AssignmentResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $members = $data['members'] ?? [];
        unset($data['members']);
        $assignment = app(AssignmentWorkflow::class)->create($data, auth()->id());
        $assignment->members()->sync($members);

        return $assignment;
    }
}
