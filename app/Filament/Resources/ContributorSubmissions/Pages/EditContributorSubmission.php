<?php

namespace App\Filament\Resources\ContributorSubmissions\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use App\Filament\Resources\ContributorSubmissions\ContributorSubmissionResource;
use App\Services\Editorial\SubmissionConverter;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditContributorSubmission extends EditRecord
{
    protected static string $resource = ContributorSubmissionResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if ($data['status'] !== $this->record->status) {
            $data['reviewed_by'] = auth()->id();
            $data['reviewed_at'] = now();
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('convert')->label('Buat draf artikel')->color('success')->requiresConfirmation()
                ->visible(fn () => $this->record->status === 'accepted' && ! $this->record->converted_article_id)
                ->action(function () {
                    $article = app(SubmissionConverter::class)->convert($this->record, auth()->id());
                    Notification::make()->title('Draf artikel dibuat: '.$article->slug)->success()->send();
                    $this->redirect(ArticleResource::getUrl('edit', ['record' => $article]));
                }),
        ];
    }
}
