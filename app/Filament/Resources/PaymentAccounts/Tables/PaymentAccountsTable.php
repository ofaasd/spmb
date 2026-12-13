<?php

namespace App\Filament\Resources\PaymentAccounts\Tables;

use App\Models\PaymentAccount;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentAccountsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Kanal')
                    ->searchable(),
                TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => PaymentAccount::TYPES[$state] ?? (string) $state)
                    ->color(fn (?string $state): string => match ($state) {
                        'cash_desk' => 'warning',
                        'payment_portal' => 'info',
                        default => 'primary',
                    }),
                TextColumn::make('bank_name')
                    ->label('Bank / Penyedia'),
                TextColumn::make('account_number')
                    ->label('No. Rekening / VA')
                    ->copyable(),
                TextColumn::make('account_holder')
                    ->label('Atas Nama'),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
