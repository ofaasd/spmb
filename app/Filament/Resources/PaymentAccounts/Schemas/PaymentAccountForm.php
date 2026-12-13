<?php

namespace App\Filament\Resources\PaymentAccounts\Schemas;

use App\Models\PaymentAccount;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PaymentAccountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Rekening / Portal Pembayaran')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Kanal Pembayaran')
                            ->placeholder('Contoh: Bank Jateng Syariah / Loket TU Sekolah')
                            ->required()
                            ->maxLength(255),
                        Select::make('type')
                            ->label('Jenis Kanal')
                            ->options(PaymentAccount::TYPES)
                            ->default('bank_transfer')
                            ->required(),
                        TextInput::make('bank_name')
                            ->label('Nama Bank / Penyedia')
                            ->maxLength(100),
                        TextInput::make('account_number')
                            ->label('Nomor Rekening / VA')
                            ->maxLength(60),
                        TextInput::make('account_holder')
                            ->label('Atas Nama')
                            ->maxLength(255),
                        TextInput::make('portal_url')
                            ->label('URL Portal Pembayaran (opsional)')
                            ->url()
                            ->maxLength(255),
                        Textarea::make('instructions')
                            ->label('Petunjuk Pembayaran')
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_active')
                            ->label('Aktif Ditampilkan')
                            ->default(true),
                    ])->columns(2),
            ]);
    }
}
