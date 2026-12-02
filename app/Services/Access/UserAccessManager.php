<?php

namespace App\Services\Access;

use App\Models\Appointment;
use App\Models\CategoryEditorAssignment;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;

class UserAccessManager
{
    private const ROLE_POSITIONS = [
        'redaktur_pelaksana' => 'Redaktur Pelaksana',
        'redaktur_berita' => 'Redaktur Berita',
        'redaktur_opini_feature' => 'Redaktur Opini dan Feature',
        'reporter' => 'Reporter',
    ];

    public static function categoryScopedRoles(): array
    {
        return array_keys(self::ROLE_POSITIONS);
    }

    public function sync(User $user, ?string $role, array $categoryIds = []): void
    {
        $roleRecord = $role ? Role::where('slug', $role)->first() : null;

        if ($roleRecord) {
            $user->roles()->sync([$roleRecord->id]);
        } else {
            $user->roles()->detach();
        }

        if (! isset(self::ROLE_POSITIONS[$role])) {
            return;
        }

        $position = Position::where('name', self::ROLE_POSITIONS[$role])->first();

        if (! $position) {
            return;
        }

        $positionIds = Position::whereIn('name', array_values(self::ROLE_POSITIONS))->pluck('id');
        Appointment::query()
            ->where('user_id', $user->id)
            ->whereIn('position_id', $positionIds)
            ->where('position_id', '!=', $position->id)
            ->where(fn ($query) => $query->whereNull('ends_at')->orWhereDate('ends_at', '>=', today()))
            ->update(['ends_at' => today()->subDay()]);

        $appointment = Appointment::query()
            ->where('user_id', $user->id)
            ->where('position_id', $position->id)
            ->whereDate('starts_at', '<=', today())
            ->where(fn ($query) => $query->whereNull('ends_at')->orWhereDate('ends_at', '>=', today()))
            ->latest('starts_at')
            ->first();

        if (! $appointment) {
            $appointment = Appointment::create([
                'user_id' => $user->id,
                'position_id' => $position->id,
                'starts_at' => today(),
                'ends_at' => null,
            ]);
        }

        $categoryIds = collect($categoryIds)
            ->map(fn ($id): int => (int) $id)
            ->filter()
            ->unique()
            ->values();

        CategoryEditorAssignment::query()
            ->where('appointment_id', $appointment->id)
            ->whereNotIn('category_id', $categoryIds)
            ->where(fn ($query) => $query->whereNull('ends_at')->orWhereDate('ends_at', '>=', today()))
            ->update(['ends_at' => today()->subDay()]);

        foreach ($categoryIds as $categoryId) {
            CategoryEditorAssignment::updateOrCreate(
                [
                    'category_id' => $categoryId,
                    'appointment_id' => $appointment->id,
                    'starts_at' => $appointment->starts_at,
                ],
                [
                    'ends_at' => null,
                    'assigned_by' => auth()->id() ?? $user->id,
                ],
            );
        }
    }
}
