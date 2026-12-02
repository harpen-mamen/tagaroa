<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use App\Services\Newsroom\AssignmentWorkflow;
use Database\Seeders\EditorialTaxonomySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AssignmentWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_assignment_status_transitions_are_validated_and_recorded(): void
    {
        $this->seed(EditorialTaxonomySeeder::class);
        $editor = User::factory()->create(['is_admin' => true, 'role' => 'super_admin']);
        $category = Category::where('slug', 'kampus')->firstOrFail();
        $workflow = app(AssignmentWorkflow::class);
        $assignment = $workflow->create([
            'code' => 'TGR-001',
            'title' => 'Liputan layanan kampus',
            'category_id' => $category->id,
            'priority' => 'high',
        ], $editor->id);

        $workflow->transition($assignment, 'assigned', $editor->id);
        $workflow->transition($assignment->refresh(), 'in_progress', $editor->id);
        $workflow->transition($assignment->refresh(), 'submitted', $editor->id);

        try {
            $workflow->transition($assignment->refresh(), 'planned', $editor->id);
            $this->fail('Transisi mundur ke planned seharusnya ditolak.');
        } catch (ValidationException) {
            $this->assertTrue(true);
        }

        $this->assertSame('submitted', $assignment->refresh()->status);
        $this->assertSame(4, $assignment->statusHistories()->count());
    }
}
