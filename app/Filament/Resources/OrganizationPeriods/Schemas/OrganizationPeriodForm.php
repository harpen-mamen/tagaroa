<?php

namespace App\Filament\Resources\OrganizationPeriods\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrganizationPeriodForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nama periode')->required()->maxLength(120),
            TextInput::make('slug')->label('Slug')->required()->alphaDash()->unique('organization_periods', 'slug', ignoreRecord: true),
            DatePicker::make('starts_at')->label('Mulai')->required(),
            DatePicker::make('ends_at')->label('Selesai')->afterOrEqual('starts_at'),
            Select::make('status')->label('Status')->options([
                'planned' => 'Direncanakan',
                'active' => 'Aktif',
                'completed' => 'Selesai',
                'archived' => 'Diarsipkan',
            ])->required()->default('planned'),
            Textarea::make('notes')->label('Catatan')->columnSpanFull(),
        ]);
    }
}
