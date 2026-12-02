<?php

namespace App\Filament\Resources\InventoryLoans\Pages;

use App\Filament\Resources\InventoryLoans\InventoryLoanResource;
use App\Services\Inventory\InventoryWorkflow;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateInventoryLoan extends CreateRecord
{
    protected static string $resource = InventoryLoanResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $itemIds = $data['items'] ?? [];
        unset($data['items']);

        return app(InventoryWorkflow::class)->requestLoan($data, $itemIds, auth()->id());
    }
}
