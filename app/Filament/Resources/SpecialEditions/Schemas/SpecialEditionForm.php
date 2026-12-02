<?php

namespace App\Filament\Resources\SpecialEditions\Schemas;

use App\Models\AcademicSemester;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SpecialEditionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('academic_semester_id')->label('Semester akademik')->options(fn () => AcademicSemester::orderByDesc('starts_at')->get()->mapWithKeys(fn ($semester) => [$semester->id => $semester->academic_year.' · '.$semester->term]))->required(),
            TextInput::make('title')->label('Judul edisi')->required()->maxLength(255),
            TextInput::make('slug')->label('Slug URL')->required()->alphaDash()->unique('special_editions', 'slug', ignoreRecord: true),
            Textarea::make('description')->label('Deskripsi')->columnSpanFull(),
            Select::make('articles')->label('Artikel anggota edisi')->relationship('articles', 'slug')->multiple()->preload()->searchable()->helperText('Halaman publik hanya menampilkan artikel yang sudah terbit.'),
        ]);
    }
}
