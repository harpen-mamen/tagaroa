<?php

namespace App\Filament\Resources\EditorialTargets\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EditorialTargetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('period_type')->label('Periode')->options(['weekly' => 'Mingguan', 'semester' => 'Semester'])->required(),
                TextInput::make('minimum_items')
                    ->required()
                    ->numeric()->minValue(0),
                TextInput::make('maximum_items')
                    ->numeric()->minValue(0),
                DatePicker::make('effective_from')
                    ->required(),
                DatePicker::make('effective_until')->afterOrEqual('effective_from'),
            ]);
    }
}
