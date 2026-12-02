<?php

namespace App\Filament\Resources\Articles\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ArticlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('workingRevision.title')->label('Judul naskah')->searchable(),
                TextColumn::make('category.name')->label('Rubrik')->sortable(),
                TextColumn::make('workingRevision.format.name')->label('Format'),
                TextColumn::make('status')->label('Status')->badge()->color(fn (string $state): string => match ($state) {
                    'published' => 'success',
                    'approved', 'scheduled' => 'info',
                    'in_review', 'revision_requested' => 'warning',
                    'withdrawn' => 'danger',
                    default => 'gray',
                }),
                TextColumn::make('first_published_at')->label('Terbit pertama')->dateTime('d M Y H:i', 'Asia/Makassar')->sortable(),
                TextColumn::make('updated_at')->label('Diperbarui')->dateTime('d M Y H:i', 'Asia/Makassar')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options([
                    'draft' => 'Draft',
                    'in_review' => 'Review',
                    'revision_requested' => 'Perlu revisi',
                    'approved' => 'Disetujui',
                    'scheduled' => 'Terjadwal',
                    'published' => 'Terbit',
                    'withdrawn' => 'Ditarik',
                ]),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
