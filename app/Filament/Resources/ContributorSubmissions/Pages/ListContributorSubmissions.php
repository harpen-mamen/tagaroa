<?php

namespace App\Filament\Resources\ContributorSubmissions\Pages;

use App\Filament\Resources\ContributorSubmissions\ContributorSubmissionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListContributorSubmissions extends ListRecords
{
    protected static string $resource = ContributorSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
