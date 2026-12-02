<?php

namespace App\Filament\Resources\InventoryLoans;

use App\Filament\Resources\InventoryLoans\Pages\CreateInventoryLoan;
use App\Filament\Resources\InventoryLoans\Pages\ListInventoryLoans;
use App\Models\InventoryItem;
use App\Models\InventoryLoan;
use App\Services\Inventory\InventoryWorkflow;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InventoryLoanResource extends Resource
{
    protected static ?string $model = InventoryLoan::class;

    protected static ?string $navigationLabel = 'Peminjaman Inventaris';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowPathRoundedSquare;

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermissionTo('inventory.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasPermissionTo('inventory.loan.request') ?? false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('reference')->label('Nomor peminjaman')->required()->maxLength(255)->unique('inventory_loans', 'reference', ignoreRecord: true),
            DateTimePicker::make('due_at')->label('Rencana pengembalian')->required()->minDate(now()),
            Select::make('items')->label('Barang yang dipinjam')->options(fn () => InventoryItem::where('status', 'available')->orderBy('name')->get()->mapWithKeys(fn (InventoryItem $item) => [$item->id => $item->inventory_code.' — '.$item->name]))->multiple()->required()->searchable()->preload(),
            Textarea::make('purpose')->label('Keperluan')->required()->columnSpanFull(),
            Textarea::make('notes')->label('Catatan')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')->label('Referensi')->searchable()->sortable(),
                TextColumn::make('borrower.name')->label('Peminjam')->sortable(),
                TextColumn::make('items.item.name')->label('Barang')->listWithLineBreaks(),
                TextColumn::make('due_at')->label('Jatuh tempo')->dateTime('d M Y H:i', 'Asia/Makassar')->sortable(),
                TextColumn::make('status')->label('Status')->badge()->sortable(),
            ])
            ->recordActions([
                Action::make('approve')
                    ->label('Setujui')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (InventoryLoan $record): bool => $record->status === 'requested' && (auth()->user()?->hasPermissionTo('inventory.loan.approve') ?? false))
                    ->action(function (InventoryLoan $record): void {
                        app(InventoryWorkflow::class)->approveLoan($record, auth()->id());
                        Notification::make()->title('Peminjaman disetujui.')->success()->send();
                    }),
                Action::make('return')
                    ->label('Terima pengembalian')
                    ->icon(Heroicon::OutlinedArrowUturnLeft)
                    ->color('warning')
                    ->requiresConfirmation()
                    ->visible(fn (InventoryLoan $record): bool => $record->status === 'borrowed' && (auth()->user()?->hasPermissionTo('inventory.manage') ?? false))
                    ->action(function (InventoryLoan $record): void {
                        app(InventoryWorkflow::class)->returnLoan($record, auth()->id());
                        Notification::make()->title('Barang dikembalikan dan status aset dipulihkan.')->success()->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListInventoryLoans::route('/'),
            'create' => CreateInventoryLoan::route('/create'),
        ];
    }
}
