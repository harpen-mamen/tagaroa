<?php

namespace App\Filament\Resources\SpecialEditions\Pages;

use App\Filament\Resources\SpecialEditions\SpecialEditionResource;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditSpecialEdition extends EditRecord
{
    protected static string $resource = SpecialEditionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('publish')->label('Terbitkan edisi')->color('success')->requiresConfirmation()
                ->visible(fn () => $this->record->status !== 'published')
                ->action(function () {
                    $this->record->update(['status' => 'published', 'published_at' => now()]);
                    Notification::make()->title('Edisi khusus terbit')->success()->send();
                    $this->redirect(SpecialEditionResource::getUrl('edit', ['record' => $this->record]));
                }),
        ];
    }
}
