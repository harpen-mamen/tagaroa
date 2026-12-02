<?php

namespace App\Filament\Resources\OrganizationDocuments\Pages;

use App\Filament\Resources\OrganizationDocuments\OrganizationDocumentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrganizationDocuments extends ListRecords
{
    protected static string $resource = OrganizationDocumentResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
