<?php

namespace App\Filament\Resources\CategoryEditorAssignments\Pages;

use App\Filament\Resources\CategoryEditorAssignments\CategoryEditorAssignmentResource;
use App\Services\Editorial\CategoryAssignmentValidator;
use Carbon\Carbon;
use Filament\Resources\Pages\CreateRecord;

class CreateCategoryEditorAssignment extends CreateRecord
{
    protected static string $resource = CategoryEditorAssignmentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        app(CategoryAssignmentValidator::class)->validate(
            $data['category_id'], $data['appointment_id'],
            Carbon::parse($data['starts_at']),
            isset($data['ends_at']) ? Carbon::parse($data['ends_at']) : null,
        );
        $data['assigned_by'] = auth()->id();

        return $data;
    }
}
