<?php

namespace App\Filament\Resources\Payments\Schemas;

use App\Models\Payment;
use App\Models\PaymentAccount;
use App\Models\Registration;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Pembayaran Pendaftaran')
                    ->schema([
                        Select::make('registration_id')
                            ->label('Calon Siswa (Pendaftaran)')
                            ->options(fn () => Registration::whereNotNull('full_name')->pluck('full_name', 'id'))
                            ->searchable()
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set): void {
                                if ($state) {
                                    $reg = Registration::find($state);
                                    if ($reg) {
                                        $set('user_id', $reg->user_id);
                                    }
                                }
                            }),
                        Select::make('user_id')
                            ->label('Akun User')
                            ->relationship('user', 'email')
                            ->searchable()
                            ->required(),
                        Select::make('payment_method')
                            ->label('Skema Pembayaran')
                            ->options(Payment::METHODS)
                            ->default('online')
                            ->required(),
                        Select::make('payment_account_id')
                            ->label('Rekening / Kanal Tujuan')
                            ->options(PaymentAccount::pluck('name', 'id')),
                        TextInput::make('amount')
                            ->label('Nominal Pembayaran (Rp)')
                            ->numeric()
                            ->default(50000)
                            ->prefix('Rp')
                            ->required(),
                        Select::make('status')
                            ->label('Status Pembayaran')
                            ->options(Payment::STATUSES)
                            ->default('pending_verification')
                            ->required(),
                        TextInput::make('sender_name')
                            ->label('Nama Pengirim / Pembayar'),
                        TextInput::make('sender_bank')
                            ->label('Bank / E-Wallet Pengirim'),
                        DateTimePicker::make('paid_at')
                            ->label('Tanggal & Jam Bayar'),
                        Toggle::make('is_bypass')
                            ->label('Bypass Admin (Bayar Langsung di Sekolah)')
                            ->default(false),
                        Placeholder::make('proof_preview')
                            ->label('Bukti Transfer (Private Signed URL)')
                            ->content(function (?Payment $record): HtmlString {
                                if (! $record || ! $record->proof_path) {
                                    return new HtmlString('<span class="text-sm text-gray-500">Tidak ada file bukti pembayaran.</span>');
                                }
                                $url = $record->signedProofUrl();

                                return new HtmlString("<a href=\"{$url}\" target=\"_blank\" class=\"inline-flex items-center px-3 py-1.5 rounded bg-blue-100 text-blue-800 text-xs font-semibold hover:bg-blue-200\">Buka Bukti Pembayaran ↗</a>");
                            })
                            ->columnSpanFull(),
                        FileUpload::make('proof_path')
                            ->label('Upload Bukti Pembayaran')
                            ->disk('local')
                            ->directory('payments/proofs')
                            ->columnSpanFull(),
                        Textarea::make('notes')
                            ->label('Catatan Pendaftar')
                            ->rows(2)
                            ->columnSpanFull(),
                        Textarea::make('admin_notes')
                            ->label('Catatan Admin')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }
}
