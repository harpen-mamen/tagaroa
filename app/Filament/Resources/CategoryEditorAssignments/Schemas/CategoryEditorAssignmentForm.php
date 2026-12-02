<?php

namespace App\Filament\Resources\CategoryEditorAssignments\Schemas;

use App\Models\Category;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;

class CategoryEditorAssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')->label('Rubrik')->options(fn () => Category::orderBy('display_order')->pluck('name', 'id'))->required(),
                Select::make('appointment_id')->label('Pengurus dan jabatan')->options(fn () => DB::table('appointments')->join('users', 'users.id', '=', 'appointments.user_id')->join('positions', 'positions.id', '=', 'appointments.position_id')->select('appointments.id', 'users.name as user_name', 'positions.name as position_name')->get()->mapWithKeys(fn ($row) => [$row->id => $row->user_name.' — '.$row->position_name]))->required()->searchable(),
                DatePicker::make('starts_at')->label('Mulai')->required(),
                DatePicker::make('ends_at')->label('Selesai')->afterOrEqual('starts_at'),
            ]);
    }
}
