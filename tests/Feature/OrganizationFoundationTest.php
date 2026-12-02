<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\Member;
use App\Models\MemberPeriodAssignment;
use App\Models\OrganizationPeriod;
use App\Models\Position;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrganizationFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_identity_is_separate_from_login_and_preserves_multiple_periods(): void
    {
        $account = User::factory()->create(['is_admin' => false]);
        $position = Position::create(['name' => 'Jabatan Organisasi Uji']);
        $division = Division::create(['name' => 'Divisi Uji', 'slug' => 'divisi-uji']);
        $member = Member::create([
            'user_id' => $account->id,
            'member_number' => 'TAG-001',
            'name' => 'Anggota Uji',
            'status' => 'active',
        ]);
        $first = OrganizationPeriod::create([
            'name' => 'Periode Pertama',
            'slug' => 'periode-pertama',
            'starts_at' => '2025-01-01',
            'ends_at' => '2025-12-31',
            'status' => 'completed',
        ]);
        $second = OrganizationPeriod::create([
            'name' => 'Periode Kedua',
            'slug' => 'periode-kedua',
            'starts_at' => '2026-01-01',
            'status' => 'active',
        ]);

        MemberPeriodAssignment::create([
            'member_id' => $member->id,
            'organization_period_id' => $first->id,
            'division_id' => $division->id,
            'position_id' => $position->id,
            'starts_at' => '2025-01-01',
            'ends_at' => '2025-12-31',
            'status' => 'completed',
        ]);
        MemberPeriodAssignment::create([
            'member_id' => $member->id,
            'organization_period_id' => $second->id,
            'division_id' => $division->id,
            'position_id' => $position->id,
            'starts_at' => '2026-01-01',
            'status' => 'active',
        ]);

        $this->assertSame($account->id, $member->user->id);
        $this->assertCount(2, $member->periodAssignments()->get());
        $this->assertDatabaseCount('organization_periods', 2);
    }
}
