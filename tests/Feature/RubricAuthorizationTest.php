<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Category;
use App\Models\CategoryEditorAssignment;
use App\Models\ContentFormat;
use App\Models\Position;
use App\Models\User;
use App\Services\Access\UserAccessManager;
use App\Services\Editorial\ArticleEditor;
use Database\Seeders\EditorialTaxonomySeeder;
use Database\Seeders\OrganizationStructureSeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RubricAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_rubric_admin_is_limited_to_the_assigned_rubric(): void
    {
        $this->seed(EditorialTaxonomySeeder::class);
        $superAdmin = User::factory()->create(['is_admin' => true, 'role' => 'super_admin']);
        $rubricAdmin = User::factory()->create(['is_admin' => true, 'role' => 'rubric_admin']);
        $category = Category::where('slug', 'kampus')->firstOrFail();
        $position = Position::where('name', 'Redaktur Berita')->firstOrFail();
        $appointment = Appointment::create(['user_id' => $rubricAdmin->id, 'position_id' => $position->id, 'starts_at' => '2026-01-01']);
        CategoryEditorAssignment::create([
            'category_id' => $category->id,
            'appointment_id' => $appointment->id,
            'starts_at' => '2026-01-01',
            'assigned_by' => $superAdmin->id,
        ]);

        $this->actingAs($rubricAdmin)->get('/admin/articles')->assertOk();
        $this->actingAs($rubricAdmin)->get('/admin/users')->assertForbidden();
        $this->actingAs($rubricAdmin)->get('/admin/category-editor-assignments')->assertForbidden();

        $this->actingAs($rubricAdmin);
        $this->expectException(AuthorizationException::class);
        app(ArticleEditor::class)->createDraft([
            'category_id' => Category::where('slug', 'suara')->firstOrFail()->id,
            'content_format_id' => ContentFormat::where('slug', 'berita')->firstOrFail()->id,
            'slug' => 'rubric-forbidden',
            'title' => 'Tidak boleh dibuat',
            'body' => 'Naskah uji',
            'content_kind' => 'journalistic',
        ], $rubricAdmin->id);
    }

    public function test_expired_appointment_removes_rubric_access(): void
    {
        $this->seed(EditorialTaxonomySeeder::class);
        $rubricAdmin = User::factory()->create(['is_admin' => true, 'role' => 'rubric_admin']);
        $category = Category::where('slug', 'kampus')->firstOrFail();
        $position = Position::where('name', 'Redaktur Berita')->firstOrFail();
        $appointment = Appointment::create([
            'user_id' => $rubricAdmin->id,
            'position_id' => $position->id,
            'starts_at' => today()->subYear(),
            'ends_at' => today()->subDay(),
        ]);
        CategoryEditorAssignment::create([
            'category_id' => $category->id,
            'appointment_id' => $appointment->id,
            'starts_at' => today()->subYear(),
            'assigned_by' => $rubricAdmin->id,
        ]);

        $this->assertFalse($rubricAdmin->canManageCategory($category->id));
    }

    public function test_redaktur_role_can_be_assigned_to_specific_rubrics(): void
    {
        $this->seed([RbacSeeder::class, EditorialTaxonomySeeder::class, OrganizationStructureSeeder::class]);
        $redaktur = User::factory()->create(['is_admin' => true, 'role' => 'redaktur_berita']);
        $kampus = Category::where('slug', 'kampus')->firstOrFail();
        $nusaUtara = Category::where('slug', 'nusa-utara')->firstOrFail();

        app(UserAccessManager::class)->sync($redaktur, 'redaktur_berita', [$kampus->id]);

        $this->assertTrue($redaktur->hasPermissionTo('editorial.article.create'));
        $this->assertTrue($redaktur->canManageCategory($kampus->id));
        $this->assertFalse($redaktur->canManageCategory($nusaUtara->id));
        $this->assertSame([$kampus->id], $redaktur->accessibleCategoryIds());
    }
}
