<?php

namespace App\Filament\Resources\FinancialTransactions\Pages;

use App\Filament\Resources\FinancialTransactions\FinancialTransactionResource;
use App\Services\Finance\FinanceWorkflow;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CreateFinancialTransaction extends CreateRecord
{
    protected static string $resource = FinancialTransactionResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $paths = $data['attachment_uploads'] ?? [];
        unset($data['attachment_uploads']);
        $transaction = app(FinanceWorkflow::class)->record($data, auth()->id());
        $disk = Storage::disk('private');

        foreach ($paths as $path) {
            $transaction->attachments()->create([
                'disk' => 'private',
                'path' => $path,
                'original_name' => basename($path),
                'mime_type' => $disk->mimeType($path),
                'size' => $disk->size($path),
            ]);
        }

        return $transaction;
    }
}
