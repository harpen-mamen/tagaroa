<?php

namespace App\Filament\Resources\EditorialTargets\Pages;

use App\Filament\Resources\EditorialTargets\EditorialTargetResource;
use Filament\Resources\Pages\EditRecord;

class EditEditorialTarget extends EditRecord
{
    protected static string $resource = EditorialTargetResource::class;

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
