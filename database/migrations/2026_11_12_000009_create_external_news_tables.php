<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('external_news_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('provider', 50);
            $table->string('endpoint');
            $table->text('query')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_synced_at')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamps();
        });

        Schema::create('external_news_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('external_news_source_id')->constrained()->cascadeOnDelete();
            $table->string('external_id')->nullable();
            $table->string('title');
            $table->text('excerpt')->nullable();
            $table->string('source_name')->nullable();
            $table->string('source_domain')->nullable();
            $table->string('canonical_url', 500);
            $table->text('image_url')->nullable();
            $table->string('language', 30)->nullable();
            $table->string('source_country', 10)->nullable();
            $table->string('rights_mode', 40)->default('metadata_link_only');
            $table->string('status', 30)->default('visible');
            $table->timestamp('published_at')->nullable();
            // MariaDB 10.4 rejects a non-null timestamp without a default.
            // The importer always supplies this value when inserting an item.
            $table->timestamp('discovered_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->unique(['external_news_source_id', 'canonical_url'], 'external_news_source_url_unique');
            $table->index(['status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('external_news_items');
        Schema::dropIfExists('external_news_sources');
    }
};
