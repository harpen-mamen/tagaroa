<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use App\Services\Access\UserAccessManager;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $categoryIds = $data['category_ids'] ?? [];
        unset($data['category_ids']);

        $user = User::create($data);
        app(UserAccessManager::class)->sync($user, $user->role, $categoryIds);

        return $user;
    }
}
