<?php

namespace App\Filament\Resources\WorkPrograms;

use App\Filament\Resources\WorkPrograms\Pages\CreateWorkProgram;
use App\Filament\Resources\WorkPrograms\Pages\ListWorkPrograms;
use App\Models\Division;
use App\Models\OrganizationPeriod;
use App\Models\WorkProgram;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WorkProgramResource extends Resource
{
    protected static ?string $model = WorkProgram::class;

    protected static ?string $navigationLabel = 'Program Kerja';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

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
            Select::make('organization_period_id')->label('Periode organisasi')->options(fn () => OrganizationPeriod::orderByDesc('starts_at')->pluck('name', 'id'))->searchable()->nullable(),
            Select::make('division_id')->label('Divisi')->options(fn () => Division::where('is_active', true)->orderBy('name')->pluck('name', 'id'))->searchable()->nullable(),
            TextInput::make('name')->label('Nama program')->required()->maxLength(255)->columnSpanFull(),
            Textarea::make('objective')->label('Tujuan')->columnSpanFull(),
            DatePicker::make('starts_at')->label('Mulai'),
            DatePicker::make('ends_at')->label('Selesai')->afterOrEqual('starts_at'),
            Select::make('status')->label('Status')->options(['planned' => 'Direncanakan', 'active' => 'Berjalan', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'])->default('planned')->required(),
            Select::make('responsible_user_id')->label('Penanggung jawab')->relationship('responsibleUser', 'name')->searchable()->preload()->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label('Program')->searchable()->sortable(),
            TextColumn::make('period.name')->label('Periode'),
            TextColumn::make('division.name')->label('Divisi'),
            TextColumn::make('responsibleUser.name')->label('Penanggung jawab')->placeholder('Belum ditentukan'),
            TextColumn::make('status')->label('Status')->badge(),
            TextColumn::make('starts_at')->label('Mulai')->date()->sortable(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListWorkPrograms::route('/'),
            'create' => CreateWorkProgram::route('/create'),
        ];
    }
}
