<?php

namespace App\Filament\Resources\MemberPeriodAssignments\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MemberPeriodAssignmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('member.name')->label('Anggota')->searchable()->sortable(),
            TextColumn::make('period.name')->label('Periode')->sortable(),
            TextColumn::make('division.name')->label('Divisi')->placeholder('—'),
            TextColumn::make('position.name')->label('Jabatan')->placeholder('—'),
            TextColumn::make('starts_at')->label('Mulai')->date()->sortable(),
            TextColumn::make('ends_at')->label('Selesai')->date()->sortable(),
            TextColumn::make('status')->label('Status')->badge(),
        ])->recordActions([
            EditAction::make(),
        ]);
    }
}
