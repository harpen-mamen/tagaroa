<?php

namespace App\Filament\Resources\EditorialPlans\Schemas;

use App\Models\Article;
use App\Models\Category;
use App\Models\ContentFormat;
use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EditorialPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('category_id')->label('Rubrik')->options(fn () => Category::where('is_active', true)->whereIn('id', auth()->user()?->accessibleCategoryIds() ?? [])->orderBy('display_order')->pluck('name', 'id'))->required()->searchable(),
            Select::make('content_format_id')->label('Format')->options(fn () => ContentFormat::where('is_active', true)->pluck('name', 'id'))->searchable(),
            TextInput::make('planned_title')->label('Judul rencana')->required()->columnSpanFull(),
            Textarea::make('brief')->label('Brief liputan')->columnSpanFull(),
            DateTimePicker::make('planned_publish_at')->label('Rencana terbit (WITA)')->timezone('Asia/Makassar')->required(),
            Select::make('responsible_user_id')->label('Penanggung jawab')->options(fn () => User::orderBy('name')->pluck('name', 'id'))->searchable(),
            Select::make('article_id')->label('Artikel terkait')->options(fn () => Article::orderByDesc('id')->limit(100)->pluck('slug', 'id'))->searchable(),
            Select::make('status')->label('Status')->options([
                'planned' => 'Direncanakan', 'assigned' => 'Ditugaskan', 'in_progress' => 'Dikerjakan',
                'ready' => 'Siap', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan',
            ])->required()->default('planned'),
        ]);
    }
}
