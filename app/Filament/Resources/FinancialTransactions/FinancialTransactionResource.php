<?php

namespace App\Filament\Resources\FinancialTransactions;

use App\Filament\Resources\FinancialTransactions\Pages\CreateFinancialTransaction;
use App\Filament\Resources\FinancialTransactions\Pages\EditFinancialTransaction;
use App\Filament\Resources\FinancialTransactions\Pages\ListFinancialTransactions;
use App\Models\BudgetPeriod;
use App\Models\FinanceCategory;
use App\Models\FinancialTransaction;
use App\Services\Finance\FinanceWorkflow;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FinancialTransactionResource extends Resource
{
    protected static ?string $model = FinancialTransaction::class;

    protected static ?string $navigationLabel = 'Transaksi Keuangan';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasPermissionTo('finance.view') ?? false;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasPermissionTo('finance.transaction.record') ?? false;
    }

    public static function canEdit($record): bool
    {
        return $record->status === 'draft' && (auth()->user()?->hasPermissionTo('finance.transaction.record') ?? false);
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('reference')->label('Nomor referensi')->required()->maxLength(255)->unique('financial_transactions', 'reference', ignoreRecord: true),
            Select::make('finance_category_id')->label('Kategori')->options(fn () => FinanceCategory::where('is_active', true)->orderBy('name')->pluck('name', 'id'))->required()->searchable(),
            Select::make('budget_period_id')->label('Periode anggaran')->options(fn () => BudgetPeriod::where('status', 'open')->orderByDesc('starts_at')->pluck('name', 'id'))->searchable()->nullable(),
            Select::make('type')->label('Jenis')->options(['income' => 'Pemasukan', 'expense' => 'Pengeluaran'])->required(),
            DatePicker::make('transaction_date')->label('Tanggal transaksi')->required()->default(now()),
            TextInput::make('amount')->label('Nominal')->numeric()->minValue(0)->required(),
            TextInput::make('counterparty')->label('Pihak terkait')->maxLength(255),
            Textarea::make('description')->label('Uraian')->required()->columnSpanFull(),
            FileUpload::make('attachment_uploads')
                ->label('Bukti transaksi')
                ->disk('private')
                ->directory('finance/attachments')
                ->multiple()
                ->maxSize(10240)
                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                ->helperText('Bukti disimpan privat dan hanya dapat diunduh oleh pengguna berwenang.')
                ->columnSpanFull(),
            Textarea::make('notes')->label('Catatan')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')->label('Referensi')->searchable()->sortable(),
                TextColumn::make('category.name')->label('Kategori')->sortable(),
                TextColumn::make('type')->label('Jenis')->badge(),
                TextColumn::make('transaction_date')->label('Tanggal')->date()->sortable(),
                TextColumn::make('amount')->label('Nominal')->money('IDR')->sortable(),
                TextColumn::make('recordedBy.name')->label('Dicatat oleh'),
                TextColumn::make('status')->label('Status')->badge()->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('submit')
                    ->label('Ajukan')
                    ->icon(Heroicon::OutlinedPaperAirplane)
                    ->color('warning')
                    ->requiresConfirmation()
                    ->visible(fn (FinancialTransaction $record): bool => $record->status === 'draft' && $record->recorded_by === auth()->id())
                    ->action(function (FinancialTransaction $record): void {
                        app(FinanceWorkflow::class)->submit($record, auth()->id());
                        Notification::make()->title('Transaksi diajukan untuk verifikasi.')->success()->send();
                    }),
                Action::make('approve')
                    ->label('Setujui')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (FinancialTransaction $record): bool => $record->status === 'pending' && (auth()->user()?->hasPermissionTo('finance.transaction.approve') ?? false))
                    ->action(function (FinancialTransaction $record): void {
                        app(FinanceWorkflow::class)->decide($record, auth()->id(), 'approved');
                        Notification::make()->title('Transaksi disetujui.')->success()->send();
                    }),
                Action::make('reject')
                    ->label('Tolak')
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->form([Textarea::make('reason')->label('Alasan penolakan')->required()])
                    ->visible(fn (FinancialTransaction $record): bool => $record->status === 'pending' && (auth()->user()?->hasPermissionTo('finance.transaction.approve') ?? false))
                    ->action(function (FinancialTransaction $record, array $data): void {
                        app(FinanceWorkflow::class)->decide($record, auth()->id(), 'rejected', $data['reason']);
                        Notification::make()->title('Transaksi ditolak.')->success()->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFinancialTransactions::route('/'),
            'create' => CreateFinancialTransaction::route('/create'),
            'edit' => EditFinancialTransaction::route('/{record}/edit'),
        ];
    }
}
