<?php

namespace App\Filament\Resources\Assignments\Pages;

use App\Filament\Resources\Assignments\AssignmentResource;
use App\Services\Newsroom\AssignmentWorkflow;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditAssignment extends EditRecord
{
    protected static string $resource = AssignmentResource::class;

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $members = $data['members'] ?? [];
        unset($data['members']);
        $previousStatus = $record->status;
        $nextStatus = $data['status'] ?? $previousStatus;
        unset($data['status']);
        $record->update($data);
        $record->members()->sync($members);
        if ($nextStatus !== $previousStatus) {
            app(AssignmentWorkflow::class)->transition($record, $nextStatus, auth()->id());
        }

        return $record->refresh();
    }
}
