<?php

namespace App\Filament\Resources\Members\Schemas;

use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('member_number')->label('Nomor anggota')->maxLength(50)->unique('members', 'member_number', ignoreRecord: true),
            Select::make('user_id')->label('Akun login terkait')->options(fn () => User::orderBy('name')->pluck('name', 'id'))->searchable()->nullable(),
            TextInput::make('name')->label('Nama lengkap')->required()->maxLength(160),
            TextInput::make('preferred_name')->label('Nama panggilan')->maxLength(100),
            TextInput::make('contact_email')->label('Email organisasi')->email()->maxLength(190),
            TextInput::make('phone')->label('Nomor kontak')->maxLength(40),
            DatePicker::make('joined_at')->label('Tanggal bergabung'),
            Select::make('status')->label('Status')->options([
                'candidate' => 'Calon anggota',
                'trainee' => 'Peserta kaderisasi',
                'active' => 'Aktif',
                'inactive' => 'Nonaktif',
                'demissioner' => 'Demisioner',
                'alumni' => 'Alumni',
            ])->required()->default('candidate'),
            Textarea::make('notes')->label('Catatan internal')->columnSpanFull(),
        ]);
    }
}
