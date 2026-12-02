<?php

namespace App\Services\Finance;

use App\Models\FinancialTransaction;
use App\Models\TransactionApproval;
use App\Models\User;
use App\Services\Audit\AuditLogger;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FinanceWorkflow
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function record(array $data, int $userId): FinancialTransaction
    {
        $this->authorize($userId, 'finance.transaction.record');

        $transaction = FinancialTransaction::create($data + ['recorded_by' => $userId, 'status' => 'draft']);
        $this->auditLogger->record($userId, 'finance.transaction.created', $transaction, after: [
            'status' => $transaction->status,
            'reference' => $transaction->reference,
            'amount' => (string) $transaction->amount,
        ]);

        return $transaction;
    }

    public function submit(FinancialTransaction $transaction, int $userId): FinancialTransaction
    {
        $this->authorize($userId, 'finance.transaction.record');

        if ($transaction->recorded_by !== $userId || $transaction->status !== 'draft') {
            throw ValidationException::withMessages(['status' => 'Hanya transaksi draft milik pencatat yang dapat diajukan.']);
        }

        $before = ['status' => $transaction->status];
        $transaction->update(['status' => 'pending']);
        $this->auditLogger->record($userId, 'finance.transaction.submitted', $transaction, before: $before, after: ['status' => 'pending']);

        return $transaction->refresh();
    }

    public function decide(FinancialTransaction $transaction, int $userId, string $decision, ?string $reason = null): FinancialTransaction
    {
        $this->authorize($userId, 'finance.transaction.approve');

        if ($transaction->recorded_by === $userId) {
            throw new AuthorizationException('Pencatat transaksi tidak boleh menyetujui transaksi yang sama.');
        }

        if ($transaction->status !== 'pending' || ! in_array($decision, ['approved', 'rejected'], true)) {
            throw ValidationException::withMessages(['status' => 'Transaksi tidak berada pada tahap persetujuan yang sah.']);
        }

        return DB::transaction(function () use ($transaction, $userId, $decision, $reason) {
            $before = ['status' => $transaction->status, 'verified_by' => $transaction->verified_by];
            TransactionApproval::create([
                'financial_transaction_id' => $transaction->id,
                'approver_id' => $userId,
                'decision' => $decision,
                'reason' => $reason,
                'decided_at' => now(),
            ]);
            $transaction->update([
                'status' => $decision,
                'verified_by' => $userId,
                'verified_at' => now(),
            ]);
            $this->auditLogger->record($userId, 'finance.transaction.'.$decision, $transaction, before: $before, after: [
                'status' => $decision,
                'verified_by' => $userId,
            ], reason: $reason);

            return $transaction->refresh();
        });
    }

    private function authorize(int $userId, string $permission): void
    {
        if (! User::findOrFail($userId)->hasPermissionTo($permission)) {
            throw new AuthorizationException('Akun ini tidak memiliki kewenangan untuk proses keuangan tersebut.');
        }
    }
}
