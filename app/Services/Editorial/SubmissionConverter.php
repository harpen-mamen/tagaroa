<?php

namespace App\Services\Editorial;

use App\Models\Article;
use App\Models\ArticleAuthor;
use App\Models\ArticleRevision;
use App\Models\ContributorSubmission;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SubmissionConverter
{
    public function convert(ContributorSubmission $submission, int $userId): Article
    {
        return DB::transaction(function () use ($submission, $userId) {
            $submission = ContributorSubmission::lockForUpdate()->findOrFail($submission->id);
            if ($submission->status !== 'accepted' || $submission->converted_article_id) {
                throw ValidationException::withMessages(['submission' => 'Kiriman belum diterima atau sudah pernah dikonversi.']);
            }
            $slug = Str::slug($submission->title).'-'.$submission->id;
            $article = Article::create(['category_id' => $submission->category_id, 'slug' => $slug, 'status' => 'draft', 'content_kind' => 'journalistic']);
            $revision = ArticleRevision::create(['article_id' => $article->id, 'content_format_id' => $submission->content_format_id, 'version' => 1, 'title' => $submission->title, 'body' => $submission->body, 'created_by' => $userId]);
            $article->update(['working_revision_id' => $revision->id]);
            ArticleAuthor::create(['article_id' => $article->id, 'contributor_submission_id' => $submission->id, 'author_name' => $submission->contributor_name, 'display_order' => 0]);
            $submission->update(['converted_article_id' => $article->id]);

            return $article;
        });
    }
}
