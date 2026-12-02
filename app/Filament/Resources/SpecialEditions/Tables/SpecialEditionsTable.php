<?php

namespace App\Filament\Resources\SpecialEditions\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SpecialEditionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Edisi')->searchable(),
                TextColumn::make('semester.academic_year')->label('Tahun akademik'),
                TextColumn::make('semester.term')->label('Semester'),
                TextColumn::make('status')->label('Status')->badge(),
                TextColumn::make('published_at')->label('Terbit WITA')->dateTime('d M Y H:i', 'Asia/Makassar')->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
