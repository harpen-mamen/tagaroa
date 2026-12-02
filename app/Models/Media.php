<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::saving(function (Media $media) {
            if ($media->path && Storage::disk($media->disk ?: 'public')->exists($media->path)) {
                $media->mime_type = Storage::disk($media->disk ?: 'public')->mimeType($media->path);
                $media->original_name ??= basename($media->path);
            }
        });
    }
}
