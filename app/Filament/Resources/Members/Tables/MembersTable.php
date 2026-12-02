<?php

namespace App\Filament\Resources\Members\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MembersTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('member_number')->label('Nomor')->searchable(),
            TextColumn::make('name')->label('Nama')->searchable()->sortable(),
            TextColumn::make('status')->label('Status')->badge(),
            TextColumn::make('joined_at')->label('Bergabung')->date()->sortable(),
            TextColumn::make('user.name')->label('Akun terkait')->placeholder('Belum terkait'),
        ])->recordActions([
            EditAction::make(),
        ]);
    }
}
