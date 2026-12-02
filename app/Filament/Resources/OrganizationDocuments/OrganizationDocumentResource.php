<?php

namespace App\Filament\Resources\OrganizationDocuments;

use App\Filament\Resources\OrganizationDocuments\Pages\CreateOrganizationDocument;
use App\Filament\Resources\OrganizationDocuments\Pages\ListOrganizationDocuments;
use App\Models\OrganizationDocument;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrganizationDocumentResource extends Resource
{
    protected static ?string $model = OrganizationDocument::class;

    protected static ?string $navigationLabel = 'Dokumen Organisasi';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLockClosed;

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermissionTo('organization.document.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasPermissionTo('organization.document.manage') ?? false;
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
            TextInput::make('title')->label('Judul dokumen')->required()->maxLength(255),
            Select::make('document_type')->label('Jenis dokumen')->options(['ad_art' => 'AD/ART', 'decision' => 'Keputusan organisasi', 'report' => 'Laporan', 'letter' => 'Surat', 'other' => 'Lainnya'])->required(),
            Select::make('visibility')->label('Klasifikasi')->options(['restricted' => 'Terbatas', 'confidential' => 'Rahasia'])->required()->default('restricted'),
            FileUpload::make('path')->label('Berkas')->disk('private')->directory('organization/documents')->required()->maxSize(20480)->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])->helperText('Berkas disimpan di private storage.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('Dokumen')->searchable()->sortable(),
            TextColumn::make('document_type')->label('Jenis')->badge(),
            TextColumn::make('visibility')->label('Klasifikasi')->badge(),
            TextColumn::make('uploader.name')->label('Diunggah oleh'),
            TextColumn::make('created_at')->label('Tanggal')->dateTime('d M Y H:i')->sortable(),
        ])->recordActions([
            Action::make('download')->label('Unduh')->icon(Heroicon::OutlinedArrowDownTray)->url(fn (OrganizationDocument $record): string => route('organization.documents.download', $record), shouldOpenInNewTab: false),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrganizationDocuments::route('/'),
            'create' => CreateOrganizationDocument::route('/create'),
        ];
    }
}
