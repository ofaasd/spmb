<?php

namespace App\Filament\Resources\RegistrationWaves\Schemas;

use App\Models\Registration;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RegistrationWaveForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Gelombang Pendaftaran')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Gelombang')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('code')
                            ->label('Kode Gelombang')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(30),
                        TextInput::make('academic_year')
                            ->label('Tahun Ajaran')
                            ->default('2027/2028')
                            ->required()
                            ->maxLength(20),
                        TextInput::make('quota')
                            ->label('Kuota Penerimaan')
                            ->numeric()
                            ->default(100)
                            ->required(),
                        DatePicker::make('start_date')
                            ->label('Tanggal Buka')
                            ->required(),
                        DatePicker::make('end_date')
                            ->label('Tanggal Tutup')
                            ->required(),
                        DatePicker::make('exam_date')
                            ->label('Tanggal Wawancara')
                            ->nullable()
                            ->helperText('Opsional. Kosongkan jika wawancara dapat dilakukan kapan saja saat orang tua & murid hadir di sekolah.'),
                        DatePicker::make('announcement_date')
                            ->label('Tanggal Pengumuman'),
                        TextInput::make('registration_fee')
                            ->label('Biaya Pendaftaran (Rp)')
                            ->numeric()
                            ->default(0)
                            ->prefix('Rp'),
                        Toggle::make('is_active')
                            ->label('Gelombang Aktif')
                            ->default(true),
                    ])->columns(2),
                Section::make('Jalur & Keterangan')
                    ->schema([
                        CheckboxList::make('tracks')
                            ->label('Jalur Pendaftaran')
                            ->options(Registration::TRACKS)
                            ->default(['umum'])
                            ->helperText('Saat ini seluruh pendaftaran menggunakan jalur Umum.')
                            ->required(),
                        Textarea::make('description')
                            ->label('Deskripsi / Informasi Tambahan')
                            ->rows(3),
                    ]),
            ]);
    }
}
