<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Services\Access\UserAccessManager;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['category_ids'] = $this->record->accessibleCategoryIds();

        return $data;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $categoryIds = $data['category_ids'] ?? [];
        unset($data['category_ids']);

        $record->update($data);
        app(UserAccessManager::class)->sync($record->refresh(), $record->role, $categoryIds);

        return $record;
    }

    protected function getHeaderActions(): array
    {
        return [
        ];
    }
}
