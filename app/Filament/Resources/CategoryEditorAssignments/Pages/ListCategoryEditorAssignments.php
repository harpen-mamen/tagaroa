<?php

namespace App\Filament\Resources\CategoryEditorAssignments\Pages;

use App\Filament\Resources\CategoryEditorAssignments\CategoryEditorAssignmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCategoryEditorAssignments extends ListRecords
{
    protected static string $resource = CategoryEditorAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
