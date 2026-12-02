<?php

namespace App\Filament\Resources\Divisions\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DivisionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama divisi')->required()->maxLength(120),
            TextInput::make('slug')->label('Slug')->required()->alphaDash()->unique('divisions', 'slug', ignoreRecord: true),
            Textarea::make('description')->label('Deskripsi')->columnSpanFull(),
            Toggle::make('is_active')->label('Aktif')->default(true)->required(),
        ]);
    }
}
