<?php

namespace App\Services\Organization;

use App\Models\MeetingMinute;
use App\Models\OrganizationActivity;
use App\Models\OrganizationDocument;
use App\Models\OrganizationMeeting;
use App\Models\User;
use App\Models\WorkProgram;
use App\Services\Audit\AuditLogger;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrganizationOperations
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function createProgram(array $data, int $userId): WorkProgram
    {
        $this->authorize($userId, 'organization.program.manage');
        $program = WorkProgram::create($data + ['created_by' => $userId, 'status' => $data['status'] ?? 'planned']);
        $this->auditLogger->record($userId, 'organization.program.created', $program, after: ['name' => $program->name, 'status' => $program->status]);

        return $program;
    }

    public function createActivity(array $data, int $userId): OrganizationActivity
    {
        $this->authorize($userId, 'organization.program.manage');
        $activity = OrganizationActivity::create($data + ['created_by' => $userId, 'status' => $data['status'] ?? 'planned']);
        $this->auditLogger->record($userId, 'organization.activity.created', $activity, after: ['title' => $activity->title, 'status' => $activity->status]);

        return $activity;
    }

    public function createMeeting(array $data, int $userId): OrganizationMeeting
    {
        $this->authorize($userId, 'organization.meeting.manage');
        $meeting = OrganizationMeeting::create($data + ['created_by' => $userId, 'status' => $data['status'] ?? 'planned']);
        $this->auditLogger->record($userId, 'organization.meeting.created', $meeting, after: ['title' => $meeting->title, 'starts_at' => $meeting->starts_at?->toISOString()]);

        return $meeting;
    }

    public function recordMinutes(OrganizationMeeting $meeting, array $data, int $userId): MeetingMinute
    {
        $this->authorize($userId, 'organization.meeting.manage');
        if ($meeting->minutes()->exists()) {
            throw ValidationException::withMessages(['meeting' => 'Notulen untuk rapat ini sudah tercatat.']);
        }

        $minutes = DB::transaction(fn () => $meeting->minutes()->create($data + ['recorded_by' => $userId]));
        $this->auditLogger->record($userId, 'organization.meeting.minutes_recorded', $minutes, after: ['meeting_id' => $meeting->id]);

        return $minutes;
    }

    public function approveMinutes(MeetingMinute $minutes, int $userId): MeetingMinute
    {
        $this->authorize($userId, 'organization.meeting.manage');
        if ($minutes->recorded_by === $userId) {
            throw new AuthorizationException('Pencatat notulen tidak boleh menyetujui notulen yang sama.');
        }
        if ($minutes->approved_at) {
            throw ValidationException::withMessages(['status' => 'Notulen sudah disetujui.']);
        }

        $minutes->update(['approved_by' => $userId, 'approved_at' => now()]);
        $this->auditLogger->record($userId, 'organization.meeting.minutes_approved', $minutes, after: ['approved_by' => $userId]);

        return $minutes->refresh();
    }

    public function registerDocument(array $data, int $userId): OrganizationDocument
    {
        $this->authorize($userId, 'organization.document.manage');
        if (($data['disk'] ?? 'private') !== 'private') {
            throw ValidationException::withMessages(['disk' => 'Dokumen organisasi wajib menggunakan private storage.']);
        }

        $document = OrganizationDocument::create($data + ['disk' => 'private', 'uploaded_by' => $userId]);
        $this->auditLogger->record($userId, 'organization.document.registered', $document, after: [
            'title' => $document->title,
            'visibility' => $document->visibility,
        ]);

        return $document;
    }

    private function authorize(int $userId, string $permission): void
    {
        if (! User::findOrFail($userId)->hasPermissionTo($permission)) {
            throw new AuthorizationException('Akun ini tidak memiliki kewenangan pada administrasi organisasi tersebut.');
        }
    }
}
