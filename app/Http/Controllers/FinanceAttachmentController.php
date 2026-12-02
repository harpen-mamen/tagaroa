<?php

namespace App\Http\Controllers;

use App\Models\FinancialTransaction;
use App\Models\TransactionAttachment;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinanceAttachmentController extends Controller
{
    public function download(FinancialTransaction $transaction, TransactionAttachment $attachment): StreamedResponse
    {
        abort_unless($attachment->financial_transaction_id === $transaction->id, 404);
        abort_unless(auth()->user()?->hasPermissionTo('finance.view'), 403);

        return Storage::disk($attachment->disk)->download($attachment->path, $attachment->original_name, [
            'Content-Type' => $attachment->mime_type ?: 'application/octet-stream',
            'Content-Disposition' => 'attachment; filename="'.addslashes($attachment->original_name ?: basename($attachment->path)).'"',
        ]);
    }
}
