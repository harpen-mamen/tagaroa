<?php

namespace App\Filament\Resources\Articles;

use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Filament\Resources\Articles\Pages\ListArticles;
use App\Filament\Resources\Articles\Schemas\ArticleForm;
use App\Filament\Resources\Articles\Tables\ArticlesTable;
use App\Models\Article;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static ?string $navigationLabel = 'Tulis & kelola berita';

    protected static ?string $modelLabel = 'berita atau tulisan';

    protected static ?string $pluralModelLabel = 'berita dan tulisan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Redaksi';

    public static function canViewAny(): bool
    {
        $user = auth()->user();

        return $user?->hasPermissionTo('editorial.article.create')
            || $user?->hasPermissionTo('editorial.article.review')
            || $user?->hasPermissionTo('editorial.article.approve')
            || $user?->hasPermissionTo('editorial.article.publish');
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasPermissionTo('editorial.article.create') ?? false;
    }

    public static function canEdit($record): bool
    {
        return auth()->user()?->hasPermissionTo('editorial.article.update') ?? false;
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
        return ArticleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ArticlesTable::configure($table);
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
            'index' => ListArticles::route('/'),
            'create' => CreateArticle::route('/create'),
            'edit' => EditArticle::route('/{record}/edit'),
        ];
    }
}
