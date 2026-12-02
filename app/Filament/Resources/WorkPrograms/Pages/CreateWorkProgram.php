<?php

namespace App\Filament\Resources\WorkPrograms\Pages;

use App\Filament\Resources\WorkPrograms\WorkProgramResource;
use App\Services\Organization\OrganizationOperations;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateWorkProgram extends CreateRecord
{
    protected static string $resource = WorkProgramResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return app(OrganizationOperations::class)->createProgram($data, auth()->id());
    }
}
