<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\Organization\OrganizationOperations;
use Database\Seeders\RbacSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrganizationOperationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_program_activity_meeting_minutes_and_private_document_are_audited(): void
    {
        $this->seed(RbacSeeder::class);
        Storage::fake('private');
        $recorder = User::factory()->create(['is_admin' => true, 'role' => 'super_admin']);
        $approver = User::factory()->create(['is_admin' => true, 'role' => 'super_admin']);
        $operations = app(OrganizationOperations::class);

        $program = $operations->createProgram(['name' => 'Program Kaderisasi Uji'], $recorder->id);
        $operations->createActivity(['work_program_id' => $program->id, 'title' => 'Pelatihan Uji'], $recorder->id);
        $meeting = $operations->createMeeting(['title' => 'Rapat Pengurus Uji', 'starts_at' => now()->addDay()], $recorder->id);
        $minutes = $operations->recordMinutes($meeting, ['summary' => 'Ringkasan rapat uji'], $recorder->id);

        $this->expectException(AuthorizationException::class);
        $operations->approveMinutes($minutes, $recorder->id);
    }

    public function test_minutes_can_be_approved_by_different_actor_and_documents_are_private(): void
    {
        $this->seed(RbacSeeder::class);
        Storage::fake('private');
        $recorder = User::factory()->create(['is_admin' => true, 'role' => 'super_admin']);
        $approver = User::factory()->create(['is_admin' => true, 'role' => 'super_admin']);
        $operations = app(OrganizationOperations::class);
        $meeting = $operations->createMeeting(['title' => 'Rapat Approval Uji', 'starts_at' => now()->addDay()], $recorder->id);
        $minutes = $operations->recordMinutes($meeting, ['summary' => 'Notulen untuk approval'], $recorder->id);
        $operations->approveMinutes($minutes, $approver->id);

        Storage::disk('private')->put('organization/test.pdf', 'dokumen');
        $document = $operations->registerDocument([
            'title' => 'Dokumen AD/ART Uji',
            'document_type' => 'ad_art',
            'visibility' => 'restricted',
            'path' => 'organization/test.pdf',
            'original_name' => 'test.pdf',
            'mime_type' => 'application/pdf',
            'size' => 8,
        ], $recorder->id);

        $this->assertNotNull($document->id);
        $this->assertSame('private', $document->disk);
        $this->actingAs($recorder)
            ->get(route('organization.documents.download', $document))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
        $unauthorized = User::factory()->create(['is_admin' => true, 'role' => 'rubric_admin']);
        $this->actingAs($unauthorized)
            ->get(route('organization.documents.download', $document))
            ->assertForbidden();
        $this->assertDatabaseHas('audit_logs', ['action' => 'organization.meeting.minutes_approved', 'user_id' => $approver->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'organization.document.registered', 'user_id' => $recorder->id]);
    }
}
