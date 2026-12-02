<?php

namespace App\Http\Controllers;

use App\Models\OrganizationDocument;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrganizationDocumentController extends Controller
{
    public function download(OrganizationDocument $document): StreamedResponse
    {
        abort_unless(auth()->user()?->hasPermissionTo('organization.document.view'), 403);
        abort_unless($document->disk === 'private', 404);

        return Storage::disk($document->disk)->download($document->path, $document->original_name, [
            'Content-Type' => $document->mime_type ?: 'application/octet-stream',
            'Content-Disposition' => 'attachment; filename="'.addslashes($document->original_name ?: basename($document->path)).'"',
        ]);
    }
}
