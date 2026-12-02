<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Models\ArticleRevision;
use App\Models\Category;
use App\Models\Media;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('category_id')->label('Rubrik')->options(fn () => Category::where('is_active', true)->whereIn('id', auth()->user()?->accessibleCategoryIds() ?? [])->orderBy('display_order')->pluck('name', 'id'))->required()->searchable()->live()->afterStateUpdated(fn ($set) => $set('editorial_section', null)),
            Select::make('editorial_section')->label('Subrubrik')->options(fn (Get $get) => collect(config('editorial_sections.'.Category::find($get('category_id'))?->slug, []))->pluck('name', 'slug')->all())->required()->live()->helperText('Pilih bagian tempat artikel ini akan tampil di web publik.'),
            TextInput::make('title')->label('Judul berita / tulisan')->placeholder('Tulis judul yang jelas dan menarik')->required()->maxLength(255)->columnSpanFull(),
            TextInput::make('slug')->label('Slug URL')->required()->alphaDash()->unique('articles', 'slug', ignoreRecord: true),
            Select::make('content_kind')->label('Jenis konten')->options(['journalistic' => 'Jurnalistik', 'advertorial' => 'Advertorial', 'announcement' => 'Pengumuman'])->required()->default('journalistic'),
            Textarea::make('summary')->label('Ringkasan artikel')->helperText('Inti tulisan dalam 1–2 kalimat.')->rows(3)->columnSpanFull(),
            Textarea::make('body')->label('Isi tulisan')->helperText(fn (Get $get) => match ($get('editorial_section')) {
                'foto-cerita' => 'Tulis pembuka atau konteks. Rangkaian foto dan caption dikelola di bagian visual.',
                'infografis' => 'Jelaskan konteks visual agar pembaca tetap memahami data tanpa hanya melihat gambar.',
                'video-pendek' => 'Tulis konteks, transkrip ringkas, atau keterangan penting untuk aksesibilitas.',
                default => 'Tulis naskah lengkap dengan struktur yang mudah dipindai pembaca.',
            })->rows(16)->columnSpanFull(),
            TextInput::make('video_url')->label('URL video HTTPS')->url()->maxLength(255)->visible(fn (Get $get): bool => $get('editorial_section') === 'video-pendek')->helperText('Gunakan YouTube atau Vimeo dengan HTTPS.'),
            Textarea::make('data_sources')->label('Sumber data')->rows(3)->columnSpanFull()->visible(fn (Get $get): bool => in_array($get('editorial_section'), ['artikel-ilmiah', 'infografis', 'liputan-mendalam'], true)),
            Repeater::make('visuals')->label('Visual dan foto')->helperText(fn (Get $get) => match ($get('editorial_section')) {
                'foto-cerita' => 'Minimal satu foto dengan caption dan kredit yang jelas.',
                'infografis' => 'Unggah visual infografis yang memiliki teks alternatif.',
                default => 'Tambahkan foto pendukung dengan caption, kredit, dan teks alternatif.',
            })->schema([
                FileUpload::make('local_photo')->label('Unggah visual dari perangkat')->disk('public')->directory('articles')->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(8192)->imagePreviewHeight('160'),
                Select::make('media_id')->label('Atau pilih dari pustaka media')->options(function () {
                    $user = auth()->user();
                    $query = Media::query()->where('disk', 'public');

                    if (! $user?->isSuperAdmin()) {
                        $query->whereIn('media.id', ArticleRevision::query()
                            ->join('article_revision_media', 'article_revisions.id', '=', 'article_revision_media.revision_id')
                            ->join('articles', 'articles.id', '=', 'article_revisions.article_id')
                            ->whereIn('articles.category_id', $user?->accessibleCategoryIds() ?? [])
                            ->select('article_revision_media.media_id'));
                    }

                    return $query->orderByDesc('id')->pluck('original_name', 'id');
                })->searchable(),
                TextInput::make('caption')->label('Caption')->maxLength(1000),
                TextInput::make('credit')->label('Kredit pembuat')->maxLength(255),
                TextInput::make('alt_text')->label('Teks alternatif')->required()->maxLength(255)->helperText('Jelaskan isi visual untuk pembaca screen reader.'),
            ])->columns(2)->columnSpanFull(),
        ]);
    }
}
