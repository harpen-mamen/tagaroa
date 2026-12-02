<?php

namespace App\Filament\Resources\FinanceCategories\Pages;

use App\Filament\Resources\FinanceCategories\FinanceCategoryResource;
use Filament\Resources\Pages\EditRecord;

class EditFinanceCategory extends EditRecord
{
    protected static string $resource = FinanceCategoryResource::class;
}
