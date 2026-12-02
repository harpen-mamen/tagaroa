<?php

namespace App\Filament\Resources\Assignments\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AssignmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('code')->label('Kode')->searchable()->sortable(),
            TextColumn::make('title')->label('Penugasan')->searchable()->wrap(),
            TextColumn::make('category.name')->label('Rubrik')->sortable(),
            TextColumn::make('editor.name')->label('Editor')->placeholder('Belum ditentukan'),
            TextColumn::make('priority')->label('Prioritas')->badge(),
            TextColumn::make('status')->label('Status')->badge(),
            TextColumn::make('due_at')->label('Tenggat')->dateTime('d M Y H:i', 'Asia/Makassar')->sortable(),
        ])->recordActions([
            EditAction::make(),
        ]);
    }
}
