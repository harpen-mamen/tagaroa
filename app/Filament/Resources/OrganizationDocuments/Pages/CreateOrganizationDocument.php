<?php

namespace App\Filament\Resources\OrganizationDocuments\Pages;

use App\Filament\Resources\OrganizationDocuments\OrganizationDocumentResource;
use App\Services\Organization\OrganizationOperations;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CreateOrganizationDocument extends CreateRecord
{
    protected static string $resource = OrganizationDocumentResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $path = $data['path'];
        $disk = Storage::disk('private');
        $data['disk'] = 'private';
        $data['original_name'] = basename($path);
        $data['mime_type'] = $disk->mimeType($path);
        $data['size'] = $disk->size($path);

        return app(OrganizationOperations::class)->registerDocument($data, auth()->id());
    }
}
