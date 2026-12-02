<?php

namespace App\Filament\Resources\ContributorSubmissions\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ContributorSubmissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Judul')->searchable(),
                TextColumn::make('contributor_name')->label('Pengirim')->searchable(),
                TextColumn::make('status')->label('Status')->badge(),
                TextColumn::make('created_at')->label('Dikirim')->dateTime('d M Y H:i', 'Asia/Makassar')->sortable(),
                TextColumn::make('converted_article_id')->label('Artikel')->placeholder('Belum dikonversi'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
