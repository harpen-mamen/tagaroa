<?php

namespace App\Services\Editorial;

use App\Models\ArticleRevision;
use Illuminate\Validation\ValidationException;

class RevisionValidator
{
    public function validateForReview(ArticleRevision $revision): void
    {
        $slug = $revision->format()->value('slug');
        $errors = [];
        $media = $revision->media;
        if ($slug === 'foto-cerita' && ! $media->contains(fn ($m) => str_starts_with((string) $m->mime_type, 'image/'))) {
            $errors['media'] = 'Foto cerita wajib memiliki sedikitnya satu foto.';
        }
        if ($slug === 'video-pendek' && ! $this->allowedVideoUrl($revision->video_url)) {
            $errors['video_url'] = 'Gunakan URL video HTTPS dari YouTube atau Vimeo.';
        }
        if ($slug === 'infografis') {
            if (! $media->contains(fn ($m) => str_starts_with((string) $m->mime_type, 'image/'))) {
                $errors['media'] = 'Infografis wajib memiliki gambar.';
            }
            if (blank($revision->summary)) {
                $errors['summary'] = 'Infografis wajib memiliki ringkasan yang dapat dibaca.';
            }
            if (blank($revision->data_sources)) {
                $errors['data_sources'] = 'Infografis wajib mencantumkan sumber data.';
            }
        }
        if ($errors) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function allowedVideoUrl(?string $url): bool
    {
        if (! $url || ! filter_var($url, FILTER_VALIDATE_URL) || parse_url($url, PHP_URL_SCHEME) !== 'https') {
            return false;
        }

        return in_array(strtolower((string) parse_url($url, PHP_URL_HOST)), ['youtube.com', 'www.youtube.com', 'youtu.be', 'vimeo.com', 'www.vimeo.com'], true);
    }
}
