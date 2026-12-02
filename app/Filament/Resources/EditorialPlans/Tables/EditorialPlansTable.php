<?php

namespace App\Filament\Resources\EditorialPlans\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class EditorialPlansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('planned_title')->label('Rencana')->searchable(),
                TextColumn::make('category.name')->label('Rubrik')->sortable(),
                TextColumn::make('responsibleUser.name')->label('Penanggung jawab'),
                TextColumn::make('planned_publish_at')->label('Target WITA')->dateTime('d M Y H:i', 'Asia/Makassar')->sortable(),
                TextColumn::make('status')->label('Status')->badge(),
            ])
            ->filters([
                SelectFilter::make('category')->relationship('category', 'name'),
                SelectFilter::make('status')->options(['planned' => 'Direncanakan', 'assigned' => 'Ditugaskan', 'in_progress' => 'Dikerjakan', 'ready' => 'Siap', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan']),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
