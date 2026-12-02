<?php

namespace App\Filament\Resources\OrganizationPeriods\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrganizationPeriodsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Periode')->searchable()->sortable(),
            TextColumn::make('starts_at')->label('Mulai')->date()->sortable(),
            TextColumn::make('ends_at')->label('Selesai')->date()->sortable(),
            TextColumn::make('status')->label('Status')->badge(),
        ])->recordActions([
            EditAction::make(),
        ]);
    }
}
