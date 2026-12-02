<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use App\Models\Category;
use App\Services\Editorial\ArticleEditor;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditArticle extends EditRecord
{
    protected static string $resource = ArticleResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $revision = $this->record->workingRevision;
        $data['category_id'] = $revision?->category_id ?? $this->record->category_id;
        $category = Category::find($data['category_id']);
        $section = collect(config('editorial_sections.'.$category?->slug, []))->first(function ($item) use ($revision) {
            return ($item['format'] ?? 'profil') === $revision?->format?->slug
                && (! isset($item['tag']) || $this->record->tags()->where('slug', $item['tag'])->exists());
        });
        $data['editorial_section'] = $section['slug'] ?? null;
        foreach (['content_format_id', 'title', 'summary', 'body', 'video_url', 'data_sources'] as $field) {
            $data[$field] = $revision?->{$field};
        }
        $data['tag_ids'] = $this->record->tags()->pluck('tags.id')->all();
        $data['visuals'] = $revision?->media->map(fn ($media) => [
            'media_id' => $media->id,
            'caption' => $media->pivot->caption,
            'credit' => $media->pivot->credit,
            'alt_text' => $media->pivot->alt_text,
        ])->all() ?? [];

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return app(ArticleEditor::class)->saveDraft($record, $data, auth()->id());
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('submitReview')->label('Kirim untuk review')->visible(fn () => auth()->user()?->hasPermissionTo('editorial.article.submit') ?? false)->action(function () {
                app(ArticleEditor::class)->submitForReview($this->record, auth()->id());
                Notification::make()->title('Naskah dikirim untuk review')->success()->send();
                $this->redirect(ArticleResource::getUrl('edit', ['record' => $this->record]));
            }),
            Action::make('approve')->label('Setujui revisi')->color('success')->requiresConfirmation()->visible(fn () => auth()->user()?->hasPermissionTo('editorial.article.approve') ?? false)->action(function () {
                app(ArticleEditor::class)->approve($this->record, auth()->id());
                Notification::make()->title('Revisi disetujui')->success()->send();
                $this->redirect(ArticleResource::getUrl('edit', ['record' => $this->record]));
            }),
            Action::make('publish')->label('Terbitkan')->color('primary')->requiresConfirmation()->visible(fn () => auth()->user()?->hasPermissionTo('editorial.article.publish') ?? false)->action(function () {
                app(ArticleEditor::class)->publish($this->record, auth()->id());
                Notification::make()->title('Artikel terbit')->success()->send();
                $this->redirect(ArticleResource::getUrl('edit', ['record' => $this->record]));
            }),
            Action::make('schedule')
                ->label('Jadwalkan terbit')
                ->color('info')
                ->form([DateTimePicker::make('scheduled_at')->label('Waktu terbit')->required()->minDate(now()->addMinute())])
                ->visible(fn () => $this->record->status === 'approved' && (auth()->user()?->hasPermissionTo('editorial.article.publish') ?? false))
                ->action(function (array $data) {
                    app(ArticleEditor::class)->schedule($this->record, $data['scheduled_at'], auth()->id());
                    Notification::make()->title('Artikel dijadwalkan untuk terbit')->success()->send();
                    $this->redirect(ArticleResource::getUrl('edit', ['record' => $this->record]));
                }),
            Action::make('withdraw')->label('Tarik artikel')->color('danger')->requiresConfirmation()->visible(fn () => $this->record->status === 'published' && (auth()->user()?->hasPermissionTo('editorial.article.withdraw') ?? false))->action(function () {
                app(ArticleEditor::class)->withdraw($this->record, auth()->id());
                Notification::make()->title('Artikel ditarik')->warning()->send();
                $this->redirect(ArticleResource::getUrl('edit', ['record' => $this->record]));
            }),
            Action::make('correction')
                ->label('Terbitkan koreksi')
                ->color('warning')
                ->form([
                    Select::make('correction_type')->label('Jenis koreksi')->options(['minor' => 'Koreksi minor', 'major' => 'Koreksi mayor'])->required()->default('minor'),
                    Textarea::make('note')->label('Catatan koreksi publik')->required()->minLength(10)->columnSpanFull(),
                ])
                ->visible(fn () => $this->record->status === 'published' && (auth()->user()?->hasPermissionTo('editorial.article.correct') ?? false))
                ->action(function (array $data) {
                    app(ArticleEditor::class)->addCorrection($this->record, $data, auth()->id());
                    Notification::make()->title('Koreksi artikel diterbitkan')->success()->send();
                    $this->redirect(ArticleResource::getUrl('edit', ['record' => $this->record]));
                }),
        ];
    }
}
