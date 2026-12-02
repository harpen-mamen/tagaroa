<?php

namespace App\Services\Editorial;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CategoryAssignmentValidator
{
    public function validate(int $categoryId, int $appointmentId, CarbonInterface $startsAt, ?CarbonInterface $endsAt = null): void
    {
        $appointment = DB::table('appointments')->where('id', $appointmentId)->first();
        $responsible = $appointment && DB::table('category_responsibilities')->where('category_id', $categoryId)->where('position_id', $appointment->position_id)->exists();
        $start = $startsAt->toDateString();
        $end = $endsAt?->toDateString();
        $validDates = $appointment
            && $start >= $appointment->starts_at
            && (! $appointment->ends_at || $start <= $appointment->ends_at)
            && (! $end || $end >= $start)
            && (! $end || ! $appointment->ends_at || $end <= $appointment->ends_at);
        if (! $responsible || ! $validDates) {
            throw ValidationException::withMessages(['appointment_id' => 'Jabatan atau masa berlaku appointment tidak sesuai tanggung jawab rubrik.']);
        }
    }
}
