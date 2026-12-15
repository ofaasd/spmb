<?php

namespace App\Filament\Resources\Registrations\Tables;

use App\Filament\Exports\RegistrationExporter;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\RegistrationWave;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportAction;
use Filament\Actions\ExportBulkAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RegistrationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('registration_number')
                    ->label('No. Pendaftaran')
                    ->searchable()
                    ->copyable()
                    ->placeholder('Draft'),
                TextColumn::make('full_name')
                    ->label('Nama Calon Murid')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('previous_school')
                    ->label('Asal SD/MI')
                    ->searchable()
                    ->limit(28),
                TextColumn::make('wave.code')
                    ->label('Gelombang')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('track')
                    ->label('Jalur')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => Registration::TRACKS[$state] ?? 'Umum')
                    ->color('gray'),
                TextColumn::make('selection_score_interview')
                    ->label('Nilai Wawancara')
                    ->numeric(2)
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => Registration::STATUSES[$state] ?? (string) $state)
                    ->color(fn (?string $state): string => match ($state) {
                        'accepted', 'verified' => 'success',
                        'submitted' => 'info',
                        'revision_needed' => 'warning',
                        'rejected', 'not_accepted' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('latestPayment.status')
                    ->label('Pembayaran')
                    ->badge()
                    ->placeholder('Belum Bayar')
                    ->formatStateUsing(fn (?string $state): string => Payment::STATUSES[$state] ?? 'Belum Bayar')
                    ->color(fn (?string $state): string => match ($state) {
                        'verified' => 'success',
                        'pending_verification' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(Registration::STATUSES),
                SelectFilter::make('registration_wave_id')
                    ->label('Gelombang')
                    ->options(RegistrationWave::pluck('name', 'id')),
            ])
            ->headerActions([
                ExportAction::make()
                    ->label('Ekspor Excel/CSV')
                    ->exporter(RegistrationExporter::class),
            ])
            ->recordActions([
                Action::make('bypassPayment')
                    ->label('Lunas / Bypass Bayar')
                    ->icon('heroicon-o-banknotes')
                    ->color('warning')
                    ->visible(fn (Registration $record): bool => ! $record->isPaymentVerified())
                    ->requiresConfirmation()
                    ->modalHeading('Verifikasi / Bypass Pembayaran Langsung')
                    ->modalDescription('Tandai pendaftaran ini sudah membayar Rp 50.000 (bayar langsung di sekolah atau verifikasi cepat) sehingga tombol Cetak Bukti Pendaftaran aktif.')
                    ->action(function (Registration $record): void {
                        $pending = $record->payments()->where('status', 'pending_verification')->latest('id')->first();
                        if ($pending) {
                            $pending->update([
                                'status' => 'verified',
                                'verified_by' => auth()->id(),
                                'verified_at' => now(),
                            ]);
                        } else {
                            Payment::create([
                                'registration_id' => $record->id,
                                'user_id' => $record->user_id,
                                'payment_method' => 'direct',
                                'amount' => $record->wave?->registration_fee ?: 50000,
                                'status' => 'verified',
                                'sender_name' => $record->full_name,
                                'paid_at' => now(),
                                'admin_notes' => 'Bypass pembayaran langsung oleh panitia.',
                                'is_bypass' => true,
                                'verified_by' => auth()->id(),
                                'verified_at' => now(),
                            ]);
                        }
                    }),
                Action::make('verify')
                    ->label('Verifikasi')
                    ->icon('heroicon-o-check-badge')
                    ->color('info')
                    ->form([
                        Select::make('status')
                            ->label('Keputusan Verifikasi')
                            ->options([
                                'verified' => 'Terverifikasi (Siap Wawancara)',
                                'revision_needed' => 'Perlu Perbaikan Berkas',
                                'rejected' => 'Ditolak',
                            ])
                            ->required(),
                        TextInput::make('exam_room')
                            ->label('Ruang Wawancara')
                            ->default(fn (Registration $record) => $record->exam_room),
                        DateTimePicker::make('exam_schedule')
                            ->label('Jadwal Wawancara')
                            ->nullable()
                            ->helperText('Opsional. Kosongkan jika wawancara dilakukan fleksibel saat orang tua & murid hadir di sekolah.')
                            ->default(fn (Registration $record) => $record->exam_schedule),
                        Textarea::make('verification_notes')
                            ->label('Catatan Verifikator')
                            ->default(fn (Registration $record) => $record->verification_notes)
                            ->rows(3),
                    ])
                    ->action(function (Registration $record, array $data): void {
                        $record->update([
                            'status' => $data['status'],
                            'exam_room' => $data['exam_room'] ?? null,
                            'exam_schedule' => $data['exam_schedule'] ?? null,
                            'verification_notes' => $data['verification_notes'],
                            'verified_by' => auth()->id(),
                            'verified_at' => now(),
                        ]);
                    }),
                Action::make('score')
                    ->label('Wawancara & Kelulusan')
                    ->icon('heroicon-o-academic-cap')
                    ->color('success')
                    ->form([
                        TextInput::make('selection_score_interview')
                            ->label('Nilai Wawancara')
                            ->numeric()
                            ->default(fn (Registration $record) => $record->selection_score_interview),
                        Select::make('status')
                            ->label('Keputusan Kelulusan')
                            ->options([
                                'accepted' => 'Diterima',
                                'not_accepted' => 'Tidak Diterima',
                            ])
                            ->required(),
                        Textarea::make('selection_notes')
                            ->label('Catatan Wawancara')
                            ->default(fn (Registration $record) => $record->selection_notes),
                    ])
                    ->action(function (Registration $record, array $data): void {
                        $score = $data['selection_score_interview'] ?? null;

                        $record->update([
                            'selection_score_interview' => $score,
                            'selection_final_score' => $score,
                            'selection_notes' => $data['selection_notes'],
                            'status' => $data['status'],
                            'decided_by' => auth()->id(),
                            'decided_at' => now(),
                        ]);
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    ExportBulkAction::make()->exporter(RegistrationExporter::class),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
