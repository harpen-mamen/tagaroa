<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\Category;
use App\Models\ContributorSubmission;
use App\Models\EditorialPlan;
use App\Models\EditorialTarget;
use App\Models\SpecialEdition;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EditorialOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Ringkasan redaksi';

    protected ?string $description = 'Minggu Senin–Minggu, zona WITA (Asia/Makassar). Artikel ditarik tidak masuk realisasi.';

    public static function canView(): bool
    {
        $user = auth()->user();

        return (bool) ($user?->hasPermissionTo('editorial.article.create')
            || $user?->hasPermissionTo('editorial.article.review')
            || $user?->hasPermissionTo('editorial.article.approve')
            || $user?->hasPermissionTo('editorial.article.publish'));
    }

    protected function getStats(): array
    {
        $user = auth()->user();
        $categoryIds = $user && ! $user->isSuperAdmin()
            && ! $user->hasPermissionTo('editorial.article.approve')
            && ! $user->hasPermissionTo('editorial.article.publish')
            ? $user->accessibleCategoryIds()
            : null;
        $start = Carbon::now('Asia/Makassar')->startOfWeek(Carbon::MONDAY);
        $end = $start->copy()->endOfWeek(Carbon::SUNDAY);
        $weekly = Article::published()
            ->when($categoryIds !== null, fn ($query) => $query->whereIn('category_id', $categoryIds))
            ->whereBetween('first_published_at', [$start, $end])
            ->count();
        $target = EditorialTarget::where('period_type', 'weekly')->whereDate('effective_from', '<=', $start->toDateString())
            ->where(fn ($query) => $query->whereNull('effective_until')->orWhereDate('effective_until', '>=', $start->toDateString()))
            ->orderByDesc('effective_from')->first();
        $minimum = $target?->minimum_items ?? 3;
        $maximum = $target?->maximum_items ?? 5;
        $categories = Category::where('is_active', true)
            ->when($categoryIds !== null, fn ($query) => $query->whereIn('id', $categoryIds))
            ->orderBy('display_order')
            ->get();
        $publishedByCategory = Article::published()
            ->when($categoryIds !== null, fn ($query) => $query->whereIn('category_id', $categoryIds))
            ->selectRaw('category_id, count(*) as total')
            ->groupBy('category_id')
            ->pluck('total', 'category_id');
        $missingWeekly = $categories->whereIn('slug', ['kampus', 'nusa-utara'])->filter(fn ($category) => ! Article::published()
            ->where('category_id', $category->id)
            ->whereBetween('first_published_at', [$start, $end])
            ->exists())->pluck('name')->join(', ');
        $rotatingPlans = EditorialPlan::whereIn('category_id', $categories->whereIn('slug', ['suara', 'sosok', 'lensa'])->pluck('id'))
            ->whereBetween('planned_publish_at', [$start, $end])->whereNotIn('status', ['completed', 'cancelled'])->count();
        $semesterEdition = SpecialEdition::whereHas('semester', fn ($query) => $query->whereDate('starts_at', '<=', $start->toDateString())->whereDate('ends_at', '>=', $start->toDateString()))->where('status', 'published')->count();

        $stats = [
            Stat::make('Publikasi minggu ini', $weekly.' / '.$minimum.'–'.$maximum)->description('Menghitung artikel unik menurut terbit pertama')->color($weekly < $minimum ? 'warning' : 'success'),
            Stat::make('Rubrik rutin belum terbit', $missingWeekly ?: 'Lengkap')->description('Kampus dan Nusa Utara')->color($missingWeekly ? 'warning' : 'success'),
            Stat::make('Naskah menunggu review', Article::where('status', 'in_review')->when($categoryIds !== null, fn ($query) => $query->whereIn('category_id', $categoryIds))->count())->description('Perlu pemeriksaan rubrik'),
            Stat::make('Kiriman mahasiswa', ContributorSubmission::whereIn('status', ['received', 'screening'])->when($categoryIds !== null, fn ($query) => $query->whereIn('category_id', $categoryIds))->count())->description('Menunggu pemeriksaan awal'),
            Stat::make('Rencana bergantian', $rotatingPlans)->description('Suara, Sosok, Lensa minggu ini'),
            Stat::make('Rencana terlambat', EditorialPlan::where('planned_publish_at', '<', now())->whereNotIn('status', ['completed', 'cancelled'])->count())->description('Melewati waktu rencana'),
            Stat::make('Edisi khusus semester aktif', $semesterEdition)->description('Jumlah edisi yang terbit'),
        ];

        foreach ($categories as $category) {
            $stats[] = Stat::make('Terbit · '.$category->name, (int) ($publishedByCategory[$category->id] ?? 0))
                ->description('Artikel publik saat ini');
        }

        return $stats;
    }
}
