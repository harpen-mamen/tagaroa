<?php

namespace App\Filament\Resources\OrganizationActivities;

use App\Filament\Resources\OrganizationActivities\Pages\CreateOrganizationActivity;
use App\Filament\Resources\OrganizationActivities\Pages\ListOrganizationActivities;
use App\Models\OrganizationActivity;
use App\Models\WorkProgram;
use BackedEnum;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrganizationActivityResource extends Resource
{
    protected static ?string $model = OrganizationActivity::class;

    protected static ?string $navigationLabel = 'Kegiatan Organisasi';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendar;

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermissionTo('organization.program.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasPermissionTo('organization.program.manage') ?? false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('work_program_id')->label('Program kerja')->options(fn () => WorkProgram::orderBy('name')->pluck('name', 'id'))->searchable()->nullable(),
            TextInput::make('title')->label('Nama kegiatan')->required()->maxLength(255)->columnSpanFull(),
            TextInput::make('activity_type')->label('Jenis kegiatan')->maxLength(50),
            DateTimePicker::make('starts_at')->label('Mulai'),
            DateTimePicker::make('ends_at')->label('Selesai')->afterOrEqual('starts_at'),
            TextInput::make('location')->label('Lokasi')->maxLength(255),
            Select::make('status')->label('Status')->options(['planned' => 'Direncanakan', 'ongoing' => 'Berjalan', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'])->default('planned')->required(),
            Textarea::make('description')->label('Deskripsi')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('Kegiatan')->searchable()->sortable(),
            TextColumn::make('program.name')->label('Program')->placeholder('Mandiri'),
            TextColumn::make('activity_type')->label('Jenis'),
            TextColumn::make('starts_at')->label('Mulai')->dateTime('d M Y H:i')->sortable(),
            TextColumn::make('status')->label('Status')->badge(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrganizationActivities::route('/'),
            'create' => CreateOrganizationActivity::route('/create'),
        ];
    }
}
