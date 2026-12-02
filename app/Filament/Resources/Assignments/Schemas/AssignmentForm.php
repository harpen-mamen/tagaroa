<?php

namespace App\Filament\Resources\Assignments\Schemas;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('code')->label('Kode penugasan')->required()->maxLength(60)->unique('assignments', 'code', ignoreRecord: true),
            TextInput::make('title')->label('Topik/judul liputan')->required()->maxLength(255)->columnSpanFull(),
            Select::make('category_id')->label('Rubrik')->options(fn () => Category::where('is_active', true)->orderBy('display_order')->pluck('name', 'id'))->required()->searchable(),
            Select::make('editor_user_id')->label('Editor penanggung jawab')->options(fn () => User::orderBy('name')->pluck('name', 'id'))->searchable()->nullable(),
            Select::make('members')->label('Tim liputan')->relationship('members', 'name')->multiple()->preload()->searchable(),
            TextInput::make('location')->label('Lokasi')->maxLength(255),
            DateTimePicker::make('assigned_at')->label('Waktu penugasan')->timezone('Asia/Makassar'),
            DateTimePicker::make('due_at')->label('Tenggat')->timezone('Asia/Makassar')->afterOrEqual('assigned_at'),
            Select::make('priority')->label('Prioritas')->options(['low' => 'Rendah', 'normal' => 'Normal', 'high' => 'Tinggi', 'urgent' => 'Mendesak'])->required()->default('normal'),
            Select::make('status')->label('Status')->options([
                'planned' => 'Direncanakan',
                'assigned' => 'Ditugaskan',
                'in_progress' => 'Dikerjakan',
                'submitted' => 'Dilaporkan',
                'completed' => 'Selesai',
                'on_hold' => 'Ditunda',
                'cancelled' => 'Dibatalkan',
            ])->required()->default('planned'),
            Select::make('article_id')->label('Artikel hasil')->options(fn () => Article::orderByDesc('id')->limit(100)->pluck('slug', 'id'))->searchable()->nullable(),
            Textarea::make('background')->label('Latar belakang')->columnSpanFull(),
            Textarea::make('objective')->label('Tujuan liputan')->columnSpanFull(),
            Textarea::make('sources')->label('Narasumber/pihak terkait')->columnSpanFull(),
            Textarea::make('notes')->label('Catatan')->columnSpanFull(),
        ]);
    }
}
