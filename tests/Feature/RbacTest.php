<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContentFormat;
use App\Models\Role;
use App\Models\User;
use App\Services\Editorial\ArticleEditor;
use Database\Seeders\EditorialTaxonomySeeder;
use Database\Seeders\RbacSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_rbac_seeder_is_idempotent_and_permissions_are_granular(): void
    {
        $this->seed(RbacSeeder::class);
        $this->seed(RbacSeeder::class);

        $admin = User::factory()->create(['is_admin' => true, 'role' => 'rubric_admin']);

        $this->assertDatabaseCount('roles', 21);
        $this->assertDatabaseCount('permissions', 32);
        $this->assertFalse($admin->hasPermissionTo('editorial.article.publish'));
        $this->assertFalse($admin->hasPermissionTo('finance.manage'));
    }

    public function test_only_pemimpin_redaksi_or_super_admin_can_approve_and_publish(): void
    {
        $this->seed([RbacSeeder::class, EditorialTaxonomySeeder::class]);
        $superAdmin = User::factory()->create(['is_admin' => true, 'role' => 'super_admin']);
        $rubricAdmin = User::factory()->create(['is_admin' => true, 'role' => 'rubric_admin']);
        $pemred = User::factory()->create(['is_admin' => false, 'role' => 'staff']);
        Role::where('slug', 'pemimpin_redaksi')->firstOrFail()->users()->attach($pemred);

        $category = Category::where('slug', 'kampus')->firstOrFail();
        $format = ContentFormat::where('slug', 'berita')->firstOrFail();
        $article = app(ArticleEditor::class)->createDraft([
            'category_id' => $category->id,
            'content_format_id' => $format->id,
            'editorial_section' => 'berita',
            'slug' => 'pemred-required',
            'title' => 'Approval Pemred',
            'body' => 'Naskah untuk menguji approval Pemimpin Redaksi.',
            'content_kind' => 'journalistic',
        ], $superAdmin->id);
        app(ArticleEditor::class)->submitForReview($article->refresh(), $superAdmin->id);

        try {
            app(ArticleEditor::class)->approve($article->refresh(), $rubricAdmin->id);
            $this->fail('Rubric admin tidak boleh menyetujui artikel.');
        } catch (AuthorizationException) {
            $this->assertTrue(true);
        }

        app(ArticleEditor::class)->approve($article->refresh(), $pemred->id);
        app(ArticleEditor::class)->publish($article->refresh(), $pemred->id);
        $this->assertSame('published', $article->refresh()->status);
    }
}
