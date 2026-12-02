<?php

namespace App\Services\Newsroom;

use App\Models\Assignment;
use App\Models\User;
use App\Services\Audit\AuditLogger;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AssignmentWorkflow
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    private const TRANSITIONS = [
        'planned' => ['assigned', 'cancelled'],
        'assigned' => ['in_progress', 'on_hold', 'cancelled'],
        'in_progress' => ['submitted', 'on_hold', 'cancelled'],
        'submitted' => ['completed', 'in_progress'],
        'on_hold' => ['in_progress', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
    ];

    public function transition(Assignment $assignment, string $status, ?int $userId = null): Assignment
    {
        $this->authorizeManage($userId);
        $from = $assignment->status;

        if ($from === $status) {
            return $assignment;
        }

        if (! in_array($status, self::TRANSITIONS[$from] ?? [], true)) {
            throw ValidationException::withMessages(['status' => "Penugasan tidak dapat berpindah dari {$from} ke {$status}."]);
        }

        return DB::transaction(function () use ($assignment, $from, $status, $userId) {
            $assignment->update(['status' => $status]);
            $assignment->statusHistories()->create([
                'from_status' => $from,
                'to_status' => $status,
                'changed_by' => $userId,
            ]);
            $this->auditLogger->record($userId, 'newsroom.assignment.status_changed', $assignment, before: ['status' => $from], after: ['status' => $status]);

            return $assignment->refresh();
        });
    }

    public function create(array $data, int $userId): Assignment
    {
        $this->authorizeManage($userId);

        return DB::transaction(function () use ($data, $userId) {
            $assignment = Assignment::create($data + ['created_by' => $userId, 'status' => $data['status'] ?? 'planned']);
            $assignment->statusHistories()->create([
                'to_status' => $assignment->status,
                'changed_by' => $userId,
            ]);
            $this->auditLogger->record($userId, 'newsroom.assignment.created', $assignment, after: ['status' => $assignment->status, 'code' => $assignment->code]);

            return $assignment;
        });
    }

    private function authorizeManage(?int $userId): void
    {
        if ($userId !== null && ! User::findOrFail($userId)->hasPermissionTo('newsroom.assignment.manage')) {
            throw new AuthorizationException('Akun ini tidak memiliki kewenangan mengelola penugasan.');
        }
    }
}
