<?php

namespace App\Filament\Resources\Media\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MediaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('path')->label('Gambar')->disk('public')->directory('articles')->image()->maxSize(8192)->required(),
                TextInput::make('original_name')->label('Nama aset')->maxLength(255),
            ]);
    }
}
