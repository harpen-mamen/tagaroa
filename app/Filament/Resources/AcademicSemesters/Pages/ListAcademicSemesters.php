<?php

namespace App\Filament\Resources\AcademicSemesters\Pages;

use App\Filament\Resources\AcademicSemesters\AcademicSemesterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAcademicSemesters extends ListRecords
{
    protected static string $resource = AcademicSemesterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
