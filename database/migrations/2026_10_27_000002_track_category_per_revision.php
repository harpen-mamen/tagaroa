<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('article_revisions', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->constrained('categories')->restrictOnDelete();
        });

        DB::table('article_revisions')
            ->join('articles', 'articles.id', '=', 'article_revisions.article_id')
            ->select('article_revisions.id', 'articles.category_id')
            ->orderBy('article_revisions.id')
            ->chunk(100, function ($rows) {
                foreach ($rows as $row) {
                    DB::table('article_revisions')->where('id', $row->id)->update(['category_id' => $row->category_id]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('article_revisions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
        });
    }
};
