<?php

namespace App\Services\Inventory;

use App\Models\InventoryItem;
use App\Models\InventoryLoan;
use App\Models\User;
use App\Services\Audit\AuditLogger;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryWorkflow
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function requestLoan(array $data, array $itemIds, int $borrowerId): InventoryLoan
    {
        $this->authorize($borrowerId, 'inventory.loan.request');
        if (! $itemIds) {
            throw ValidationException::withMessages(['items' => 'Pilih sedikitnya satu barang.']);
        }
        if (empty($data['due_at'])) {
            throw ValidationException::withMessages(['due_at' => 'Tanggal rencana pengembalian wajib diisi.']);
        }

        return DB::transaction(function () use ($data, $itemIds, $borrowerId) {
            $items = InventoryItem::whereIn('id', $itemIds)->lockForUpdate()->get();
            if ($items->count() !== count(array_unique($itemIds)) || $items->contains(fn (InventoryItem $item) => $item->status !== 'available')) {
                throw ValidationException::withMessages(['items' => 'Satu atau lebih barang tidak tersedia untuk dipinjam.']);
            }
            $loan = InventoryLoan::create($data + [
                'borrower_id' => $borrowerId,
                'status' => 'requested',
            ]);
            foreach ($items as $item) {
                $loan->items()->create(['inventory_item_id' => $item->id, 'condition_out' => $item->condition]);
            }
            $this->auditLogger->record($borrowerId, 'inventory.loan.requested', $loan, after: [
                'status' => 'requested',
                'item_ids' => $items->modelKeys(),
                'due_at' => $loan->due_at?->toISOString(),
            ]);

            return $loan;
        });
    }

    public function approveLoan(InventoryLoan $loan, int $userId): InventoryLoan
    {
        $this->authorize($userId, 'inventory.loan.approve');
        if ($loan->status !== 'requested') {
            throw ValidationException::withMessages(['status' => 'Peminjaman tidak sedang menunggu persetujuan.']);
        }

        return DB::transaction(function () use ($loan, $userId) {
            $before = ['status' => $loan->status];
            $itemIds = [];
            foreach ($loan->items()->with('item')->lockForUpdate()->get() as $loanItem) {
                if ($loanItem->item->status !== 'available') {
                    throw ValidationException::withMessages(['items' => 'Barang sudah tidak tersedia.']);
                }
                $loanItem->item->update(['status' => 'on_loan']);
                $itemIds[] = $loanItem->item->id;
            }
            $loan->update(['status' => 'borrowed', 'borrowed_at' => now(), 'approved_by' => $userId]);
            $this->auditLogger->record($userId, 'inventory.loan.approved', $loan, before: $before, after: [
                'status' => 'borrowed',
                'item_ids' => $itemIds,
            ]);

            return $loan->refresh();
        });
    }

    public function returnLoan(InventoryLoan $loan, int $userId, array $conditions = []): InventoryLoan
    {
        $this->authorize($userId, 'inventory.manage');
        if ($loan->status !== 'borrowed') {
            throw ValidationException::withMessages(['status' => 'Peminjaman belum berstatus dipinjam.']);
        }

        return DB::transaction(function () use ($loan, $conditions, $userId) {
            $before = ['status' => $loan->status];
            $itemIds = [];
            foreach ($loan->items()->with('item')->lockForUpdate()->get() as $loanItem) {
                $condition = $conditions[$loanItem->inventory_item_id] ?? $loanItem->condition_out;
                $loanItem->update(['condition_in' => $condition]);
                $loanItem->item->update(['status' => 'available', 'condition' => $condition]);
                $itemIds[] = $loanItem->item->id;
            }
            $loan->update(['status' => 'returned', 'returned_at' => now()]);
            $this->auditLogger->record($userId, 'inventory.loan.returned', $loan, before: $before, after: [
                'status' => 'returned',
                'item_ids' => $itemIds,
            ]);

            return $loan->refresh();
        });
    }

    private function authorize(int $userId, string $permission): void
    {
        if (! User::findOrFail($userId)->hasPermissionTo($permission)) {
            throw new AuthorizationException('Akun ini tidak memiliki kewenangan untuk proses inventaris tersebut.');
        }
    }
}
