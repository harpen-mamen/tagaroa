<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('article_corrections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->string('correction_type', 30)->default('minor');
            $table->text('note');
            $table->foreignId('corrected_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('published_at');
            $table->timestamps();
            $table->index(['article_id', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('article_corrections');
    }
};
