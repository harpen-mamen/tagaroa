<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\Category;
use App\Models\Role;
use App\Services\Access\UserAccessManager;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('password')
                    ->password()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn ($state): bool => filled($state))
                    ->helperText('Kosongkan saat mengedit untuk mempertahankan kata sandi lama.'),
                Toggle::make('is_admin')->label('Akses panel admin')->default(false)->disabled(fn (): bool => ! (auth()->user()?->isSuperAdmin() ?? false)),
                Select::make('role')->label('Peran')->options(function () {
                    $options = Role::query()->orderBy('name')->pluck('name', 'slug')->put('staff', 'Staf — tanpa akses panel');

                    if (! (auth()->user()?->isSuperAdmin() ?? false)) {
                        $options = $options->only(['staff']);
                    }

                    return $options->all();
                })->required()->default('staff')->live(),
                Select::make('category_ids')
                    ->label('Rubrik yang dikelola')
                    ->options(fn () => Category::query()->where('is_active', true)->orderBy('display_order')->pluck('name', 'id')->all())
                    ->multiple()
                    ->searchable()
                    ->visible(fn (Get $get): bool => in_array($get('role'), UserAccessManager::categoryScopedRoles(), true))
                    ->helperText('Pilih rubrik yang boleh dikelola akun redaksi ini. Penugasan dicatat dengan masa berlaku.'),
            ]);
    }
}
