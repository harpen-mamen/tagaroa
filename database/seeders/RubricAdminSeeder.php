<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Category;
use App\Models\CategoryEditorAssignment;
use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RubricAdminSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(EditorialTaxonomySeeder::class);

        $accounts = [
            ['kampus', 'admin-kampus@tagaroa.local', 'Admin Rubrik Kampus', 'Redaktur Berita'],
            ['nusa-utara', 'admin-nusa-utara@tagaroa.local', 'Admin Rubrik Nusa Utara', 'Redaktur Berita'],
            ['suara', 'admin-suara@tagaroa.local', 'Admin Rubrik Suara', 'Redaktur Opini dan Feature'],
            ['sosok', 'admin-sosok@tagaroa.local', 'Admin Rubrik Sosok', 'Redaktur Opini dan Feature'],
            ['lensa', 'admin-lensa@tagaroa.local', 'Admin Rubrik Lensa', 'Fotografer dan Videografer'],
        ];

        foreach ($accounts as [$categorySlug, $email, $name, $positionName]) {
            $user = User::where('email', $email)->first();
            $password = null;
            if (! $user) {
                $password = Str::random(24);
                $user = User::create(['name' => $name, 'email' => $email, 'password' => $password, 'is_admin' => true, 'role' => 'rubric_admin']);
            } else {
                $user->update(['name' => $name, 'is_admin' => true, 'role' => 'rubric_admin']);
            }

            $position = Position::where('name', $positionName)->firstOrFail();
            $appointment = Appointment::firstOrCreate([
                'user_id' => $user->id,
                'position_id' => $position->id,
                'starts_at' => '2026-01-01',
            ], ['ends_at' => null]);
            $category = Category::where('slug', $categorySlug)->firstOrFail();
            CategoryEditorAssignment::firstOrCreate([
                'category_id' => $category->id,
                'appointment_id' => $appointment->id,
                'starts_at' => '2026-01-01',
            ], ['ends_at' => null, 'assigned_by' => User::where('role', 'super_admin')->value('id') ?? $user->id]);

            if ($password) {
                echo "{$email} | {$password}\n";
            } else {
                echo "{$email} | password lama dipertahankan\n";
            }
        }
    }
}
