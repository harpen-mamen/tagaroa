<?php

namespace App\Filament\Resources\ContributorSubmissions;

use App\Filament\Resources\ContributorSubmissions\Pages\CreateContributorSubmission;
use App\Filament\Resources\ContributorSubmissions\Pages\EditContributorSubmission;
use App\Filament\Resources\ContributorSubmissions\Pages\ListContributorSubmissions;
use App\Filament\Resources\ContributorSubmissions\Schemas\ContributorSubmissionForm;
use App\Filament\Resources\ContributorSubmissions\Tables\ContributorSubmissionsTable;
use App\Models\ContributorSubmission;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ContributorSubmissionResource extends Resource
{
    protected static ?string $model = ContributorSubmission::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Kiriman Mahasiswa';

    protected static string|\UnitEnum|null $navigationGroup = 'Redaksi';

    public static function canViewAny(): bool
    {
        $user = auth()->user();

        return $user?->hasPermissionTo('editorial.article.review')
            || $user?->hasPermissionTo('editorial.article.approve');
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->hasPermissionTo('editorial.article.review')
            || auth()->user()?->hasPermissionTo('editorial.article.approve');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        if ($user && ! $user->isSuperAdmin()
            && ! $user->hasPermissionTo('editorial.article.approve')
            && ! $user->hasPermissionTo('editorial.article.publish')) {
            $query->whereIn('category_id', $user->accessibleCategoryIds());
        }

        return $query;
    }

    public static function form(Schema $schema): Schema
    {
        return ContributorSubmissionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ContributorSubmissionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContributorSubmissions::route('/'),
            'create' => CreateContributorSubmission::route('/create'),
            'edit' => EditContributorSubmission::route('/{record}/edit'),
        ];
    }
}
