<?php

namespace App\Services\Organization;

use App\Models\OrganizationPeriod;
use Illuminate\Validation\ValidationException;

class MemberAssignmentValidator
{
    public function validate(int $periodId, string $startsAt, ?string $endsAt = null): void
    {
        $period = OrganizationPeriod::findOrFail($periodId);

        if ($endsAt !== null && $endsAt < $startsAt) {
            throw ValidationException::withMessages(['ends_at' => 'Tanggal selesai tidak boleh mendahului tanggal mulai.']);
        }

        if ($startsAt < $period->starts_at->toDateString()) {
            throw ValidationException::withMessages(['starts_at' => 'Penempatan harus dimulai pada atau setelah awal periode.']);
        }

        if ($period->ends_at && ($startsAt > $period->ends_at->toDateString() || ($endsAt && $endsAt > $period->ends_at->toDateString()))) {
            throw ValidationException::withMessages(['ends_at' => 'Penempatan harus berada dalam rentang periode organisasi.']);
        }
    }
}
