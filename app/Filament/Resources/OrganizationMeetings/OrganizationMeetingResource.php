<?php

namespace App\Filament\Resources\OrganizationMeetings;

use App\Filament\Resources\OrganizationMeetings\Pages\CreateOrganizationMeeting;
use App\Filament\Resources\OrganizationMeetings\Pages\ListOrganizationMeetings;
use App\Models\OrganizationMeeting;
use App\Services\Organization\OrganizationOperations;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrganizationMeetingResource extends Resource
{
    protected static ?string $model = OrganizationMeeting::class;

    protected static ?string $navigationLabel = 'Rapat Organisasi';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermissionTo('organization.meeting.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasPermissionTo('organization.meeting.manage') ?? false;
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
            TextInput::make('title')->label('Judul rapat')->required()->maxLength(255)->columnSpanFull(),
            DateTimePicker::make('starts_at')->label('Waktu rapat')->required(),
            TextInput::make('location')->label('Lokasi')->maxLength(255),
            Textarea::make('agenda')->label('Agenda')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Rapat')->searchable()->sortable(),
                TextColumn::make('starts_at')->label('Waktu')->dateTime('d M Y H:i')->sortable(),
                TextColumn::make('location')->label('Lokasi')->placeholder('Belum ditentukan'),
                TextColumn::make('status')->label('Status')->badge(),
                TextColumn::make('minutes.approved_at')->label('Notulen disetujui')->dateTime('d M Y H:i')->placeholder('Belum'),
            ])
            ->recordActions([
                Action::make('recordMinutes')
                    ->label('Catat notulen')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->form([
                        Textarea::make('summary')->label('Ringkasan')->required()->columnSpanFull(),
                        Textarea::make('decisions')->label('Keputusan')->columnSpanFull(),
                        Textarea::make('follow_up')->label('Tindak lanjut')->columnSpanFull(),
                    ])
                    ->visible(fn (OrganizationMeeting $record): bool => ! $record->minutes && (auth()->user()?->hasPermissionTo('organization.meeting.manage') ?? false))
                    ->action(function (OrganizationMeeting $record, array $data): void {
                        app(OrganizationOperations::class)->recordMinutes($record, $data, auth()->id());
                        Notification::make()->title('Notulen berhasil dicatat.')->success()->send();
                    }),
                Action::make('approveMinutes')
                    ->label('Setujui notulen')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (OrganizationMeeting $record): bool => (bool) $record->minutes && ! $record->minutes->approved_at && (auth()->user()?->hasPermissionTo('organization.meeting.manage') ?? false))
                    ->action(function (OrganizationMeeting $record): void {
                        app(OrganizationOperations::class)->approveMinutes($record->minutes, auth()->id());
                        Notification::make()->title('Notulen disetujui.')->success()->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrganizationMeetings::route('/'),
            'create' => CreateOrganizationMeeting::route('/create'),
        ];
    }
}
