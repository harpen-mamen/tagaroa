<?php

namespace App\Filament\Resources\Appointments\Schemas;

use App\Models\Position;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class AppointmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')->label('Pengurus')->options(fn () => User::orderBy('name')->pluck('name', 'id'))->required()->searchable(),
                Select::make('position_id')->label('Jabatan')->options(fn () => Position::orderBy('name')->pluck('name', 'id'))->required()->searchable(),
                DatePicker::make('starts_at')
                    ->label('Mulai')->required(),
                DatePicker::make('ends_at')->label('Selesai')->afterOrEqual('starts_at'),
            ]);
    }
}
