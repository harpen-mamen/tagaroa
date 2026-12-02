<?php

namespace App\Filament\Resources\ContributorSubmissions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContributorSubmissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('contributor_name')->label('Nama kontributor')->disabled(),
            TextInput::make('contributor_email')->label('Email privat')->disabled(),
            TextInput::make('title')->label('Judul')->disabled()->columnSpanFull(),
            Textarea::make('body')->label('Naskah')->disabled()->rows(16)->columnSpanFull(),
            Select::make('status')->label('Hasil pemeriksaan')->options([
                'received' => 'Diterima',
                'screening' => 'Pemeriksaan awal',
                'revision_requested' => 'Minta revisi',
                'accepted' => 'Diterima redaksi',
                'rejected' => 'Ditolak',
            ])->required(),
            Textarea::make('editorial_notes')->label('Catatan redaksi (privat)')->columnSpanFull(),
            TextInput::make('converted_article_id')->label('ID artikel hasil konversi')->disabled(),
        ]);
    }
}
