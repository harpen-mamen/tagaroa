<?php

namespace App\Filament\Resources\SpecialEditions\Pages;

use App\Filament\Resources\SpecialEditions\SpecialEditionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSpecialEdition extends CreateRecord
{
    protected static string $resource = SpecialEditionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        $data['status'] = 'draft';

        return $data;
    }
}
