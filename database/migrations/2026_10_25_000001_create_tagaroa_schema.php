<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->string('accent_color', 20)->default('#123B66');
            $table->enum('publication_pattern', ['weekly', 'rotating'])->default('rotating');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        Schema::create('content_formats', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        Schema::create('coverage_regions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('disk')->default('public');
            $table->string('path');
            $table->string('mime_type')->nullable();
            $table->string('original_name')->nullable();
            $table->timestamps();
        });
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('slug')->unique();
            $table->enum('content_kind', ['journalistic', 'advertorial', 'announcement'])->default('journalistic');
            $table->enum('status', ['draft', 'in_review', 'revision_requested', 'approved', 'scheduled', 'published', 'withdrawn'])->default('draft');
            $table->foreignId('working_revision_id')->nullable();
            $table->foreignId('published_revision_id')->nullable();
            $table->timestamp('first_published_at')->nullable()->index();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamps();
        });
        Schema::create('article_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->foreignId('content_format_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('version');
            $table->string('title');
            $table->text('summary')->nullable();
            $table->longText('body')->nullable();
            $table->string('video_url')->nullable();
            $table->text('data_sources')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['article_id', 'version']);
        });
        Schema::table('articles', function (Blueprint $table) {
            $table->foreign('working_revision_id')->references('id')->on('article_revisions')->nullOnDelete();
            $table->foreign('published_revision_id')->references('id')->on('article_revisions')->nullOnDelete();
        });
        Schema::create('article_revision_regions', function (Blueprint $table) {
            $table->foreignId('revision_id')->constrained('article_revisions')->cascadeOnDelete();
            $table->foreignId('coverage_region_id')->constrained()->cascadeOnDelete();
            $table->unique(['revision_id', 'coverage_region_id']);
        });
        Schema::create('article_revision_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('revision_id')->constrained('article_revisions')->cascadeOnDelete();
            $table->foreignId('media_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->text('caption')->nullable();
            $table->string('credit')->nullable();
            $table->string('alt_text')->nullable();
            $table->timestamps();
            $table->unique(['revision_id', 'media_id', 'display_order']);
        });
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });
        Schema::create('article_tag', function (Blueprint $table) {
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->unique(['article_id', 'tag_id']);
        });
        Schema::create('article_authors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('contributor_submission_id')->nullable();
            $table->string('author_name');
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->timestamps();
        });
        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('position_id')->constrained()->restrictOnDelete();
            $table->date('starts_at');
            $table->date('ends_at')->nullable();
            $table->timestamps();
        });
        Schema::create('category_responsibilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('position_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['category_id', 'position_id']);
        });
        Schema::create('category_editor_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('appointment_id')->constrained()->restrictOnDelete();
            $table->date('starts_at');
            $table->date('ends_at')->nullable();
            $table->foreignId('assigned_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
        Schema::create('editorial_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('content_format_id')->nullable()->constrained()->nullOnDelete();
            $table->string('planned_title');
            $table->text('brief')->nullable();
            $table->timestamp('planned_publish_at');
            $table->foreignId('responsible_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('coverage_assignment_id')->nullable();
            $table->foreignId('article_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('status', ['planned', 'assigned', 'in_progress', 'ready', 'completed', 'cancelled'])->default('planned');
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
        Schema::create('editorial_targets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('period_type', ['weekly', 'semester']);
            $table->unsignedSmallInteger('minimum_items');
            $table->unsignedSmallInteger('maximum_items')->nullable();
            $table->date('effective_from');
            $table->date('effective_until')->nullable();
            $table->timestamps();
        });
        Schema::create('academic_semesters', function (Blueprint $table) {
            $table->id();
            $table->string('academic_year');
            $table->string('term');
            $table->date('starts_at');
            $table->date('ends_at');
            $table->timestamps();
            $table->unique(['academic_year', 'term']);
        });
        Schema::create('special_editions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_semester_id')->constrained()->restrictOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->foreignId('cover_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
        Schema::create('special_edition_articles', function (Blueprint $table) {
            $table->foreignId('special_edition_id')->constrained()->cascadeOnDelete();
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->unique(['special_edition_id', 'article_id']);
        });
        Schema::create('contributor_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->foreignId('content_format_id')->constrained()->restrictOnDelete();
            $table->string('contributor_name');
            $table->string('contributor_email');
            $table->unsignedBigInteger('study_program_id')->nullable();
            $table->string('title');
            $table->longText('body');
            $table->foreignId('attachment_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->timestamp('consented_at');
            $table->enum('status', ['received', 'screening', 'revision_requested', 'accepted', 'rejected'])->default('received');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('editorial_notes')->nullable();
            $table->foreignId('converted_article_id')->nullable()->unique()->constrained('articles')->nullOnDelete();
            $table->timestamps();
        });
        Schema::table('article_authors', function (Blueprint $table) {
            $table->foreign('contributor_submission_id')->references('id')->on('contributor_submissions')->nullOnDelete();
        });
    }

    public function down(): void
    {
        foreach (['article_authors', 'contributor_submissions', 'special_edition_articles', 'special_editions', 'academic_semesters', 'editorial_targets', 'editorial_plans', 'category_editor_assignments', 'category_responsibilities', 'appointments', 'positions', 'article_tag', 'tags', 'article_revision_media', 'article_revision_regions'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('articles', fn (Blueprint $table) => $table->dropForeign(['working_revision_id']));
        Schema::table('articles', fn (Blueprint $table) => $table->dropForeign(['published_revision_id']));
        foreach (['article_revisions', 'articles', 'media', 'coverage_regions', 'content_formats', 'categories'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
