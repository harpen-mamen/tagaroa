<?php

namespace App\Filament\Resources\MemberPeriodAssignments\Schemas;

use App\Models\Division;
use App\Models\Member;
use App\Models\OrganizationPeriod;
use App\Models\Position;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MemberPeriodAssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('member_id')->label('Anggota')->options(fn () => Member::orderBy('name')->pluck('name', 'id'))->required()->searchable(),
            Select::make('organization_period_id')->label('Periode')->options(fn () => OrganizationPeriod::orderByDesc('starts_at')->pluck('name', 'id'))->required()->searchable(),
            Select::make('division_id')->label('Divisi')->options(fn () => Division::where('is_active', true)->orderBy('name')->pluck('name', 'id'))->searchable()->nullable(),
            Select::make('position_id')->label('Jabatan')->options(fn () => Position::orderBy('name')->pluck('name', 'id'))->searchable()->nullable(),
            DatePicker::make('starts_at')->label('Mulai')->required(),
            DatePicker::make('ends_at')->label('Selesai')->afterOrEqual('starts_at'),
            Select::make('status')->label('Status')->options([
                'active' => 'Aktif',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ])->required()->default('active'),
            Textarea::make('notes')->label('Catatan')->columnSpanFull(),
        ]);
    }
}
