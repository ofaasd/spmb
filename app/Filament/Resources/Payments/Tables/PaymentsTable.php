<?php

namespace App\Filament\Resources\Payments\Tables;

use App\Models\Payment;
use App\Models\PaymentAccount;
use App\Models\Registration;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('registration.registration_number')
                    ->label('No. Pendaftaran')
                    ->searchable()
                    ->placeholder('Draft'),
                TextColumn::make('registration.full_name')
                    ->label('Nama Calon Siswa')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('payment_method')
                    ->label('Skema')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => Payment::METHODS[$state] ?? (string) $state)
                    ->color(fn (?string $state): string => $state === 'direct' ? 'warning' : 'info'),
                TextColumn::make('amount')
                    ->label('Nominal')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('sender_name')
                    ->label('Pengirim / Pembayar')
                    ->searchable(),
                IconColumn::make('is_bypass')
                    ->label('Bypass')
                    ->boolean(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => Payment::STATUSES[$state] ?? (string) $state)
                    ->color(fn (?string $state): string => match ($state) {
                        'verified' => 'success',
                        'pending_verification' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('paid_at')
                    ->label('Tgl Bayar')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(Payment::STATUSES),
                SelectFilter::make('payment_method')
                    ->label('Skema')
                    ->options(Payment::METHODS),
            ])
            ->headerActions([
                Action::make('bypassPayment')
                    ->label('Bypass Pembayaran (Bayar Langsung)')
                    ->icon('heroicon-o-bolt')
                    ->color('warning')
                    ->form([
                        Select::make('registration_id')
                            ->label('Pilih Calon Siswa')
                            ->options(fn () => Registration::query()
                                ->whereNotNull('full_name')
                                ->orderByDesc('id')
                                ->get()
                                ->mapWithKeys(fn (Registration $r) => [
                                    $r->id => ($r->registration_number ?? 'Draft') . ' — ' . $r->full_name,
                                ]))
                            ->searchable()
                            ->required(),
                        Select::make('payment_account_id')
                            ->label('Kanal Pembayaran')
                            ->options(PaymentAccount::pluck('name', 'id'))
                            ->default(fn () => PaymentAccount::where('type', 'cash_desk')->value('id')),
                        TextInput::make('amount')
                            ->label('Nominal (Rp)')
                            ->numeric()
                            ->default(50000)
                            ->required(),
                        Textarea::make('admin_notes')
                            ->label('Keterangan Bypass')
                            ->default('Pembayaran langsung di loket TU sekolah (bypass admin).')
                            ->rows(2),
                    ])
                    ->action(function (array $data): void {
                        $registration = Registration::findOrFail($data['registration_id']);
                        Payment::create([
                            'registration_id' => $registration->id,
                            'user_id' => $registration->user_id,
                            'payment_account_id' => $data['payment_account_id'] ?? null,
                            'payment_method' => 'direct',
                            'amount' => $data['amount'],
                            'status' => 'verified',
                            'sender_name' => $registration->full_name,
                            'paid_at' => now(),
                            'admin_notes' => $data['admin_notes'],
                            'is_bypass' => true,
                            'verified_by' => auth()->id(),
                            'verified_at' => now(),
                        ]);
                    }),
            ])
            ->recordActions([
                Action::make('verifyPayment')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Payment $record): bool => $record->status !== 'verified')
                    ->requiresConfirmation()
                    ->action(function (Payment $record): void {
                        $record->update([
                            'status' => 'verified',
                            'verified_by' => auth()->id(),
                            'verified_at' => now(),
                        ]);
                    }),
                Action::make('rejectPayment')
                    ->label('Tolak')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Payment $record): bool => $record->status !== 'rejected')
                    ->form([
                        Textarea::make('admin_notes')
                            ->label('Alasan Penolakan')
                            ->required()
                            ->rows(2),
                    ])
                    ->action(function (Payment $record, array $data): void {
                        $record->update([
                            'status' => 'rejected',
                            'admin_notes' => $data['admin_notes'],
                            'verified_by' => auth()->id(),
                            'verified_at' => now(),
                        ]);
                    }),
                Action::make('viewProof')
                    ->label('Bukti')
                    ->icon('heroicon-o-document-magnifying-glass')
                    ->color('info')
                    ->visible(fn (Payment $record): bool => ! empty($record->proof_path))
                    ->url(fn (Payment $record): string => (string) $record->signedProofUrl(), shouldOpenInNewTab: true),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
