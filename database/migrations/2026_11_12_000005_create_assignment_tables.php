<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('title');
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->text('background')->nullable();
            $table->text('objective')->nullable();
            $table->string('location')->nullable();
            $table->text('sources')->nullable();
            $table->foreignId('editor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('due_at')->nullable();
            $table->string('priority', 20)->default('normal');
            $table->string('status', 30)->default('planned');
            $table->foreignId('article_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['status', 'due_at']);
            $table->index(['category_id', 'status']);
        });

        Schema::create('assignment_members', function (Blueprint $table) {
            $table->foreignId('assignment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('member_id')->constrained()->restrictOnDelete();
            $table->string('role', 40)->default('reporter');
            $table->timestamps();
            $table->primary(['assignment_id', 'member_id']);
        });

        Schema::create('assignment_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('member_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('submitted_by')->constrained('users')->restrictOnDelete();
            $table->longText('content');
            $table->timestamp('submitted_at');
            $table->text('editor_notes')->nullable();
            $table->timestamps();
            $table->index(['assignment_id', 'submitted_at']);
        });

        Schema::create('assignment_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained()->cascadeOnDelete();
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30);
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('reason')->nullable();
            $table->timestamps();
            $table->index(['assignment_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignment_status_histories');
        Schema::dropIfExists('assignment_reports');
        Schema::dropIfExists('assignment_members');
        Schema::dropIfExists('assignments');
    }
};
