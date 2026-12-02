<?php

namespace App\Filament\Resources\AcademicSemesters\Pages;

use App\Filament\Resources\AcademicSemesters\AcademicSemesterResource;
use Filament\Resources\Pages\EditRecord;

class EditAcademicSemester extends EditRecord
{
    protected static string $resource = AcademicSemesterResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
