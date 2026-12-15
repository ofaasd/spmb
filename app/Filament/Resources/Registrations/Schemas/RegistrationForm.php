<?php

namespace App\Filament\Resources\Registrations\Schemas;

use App\Models\Registration;
use App\Models\RegistrationWave;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class RegistrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Data Pendaftaran')
                    ->tabs([
                        Tab::make('Status & Gelombang')
                            ->schema([
                                TextInput::make('registration_number')
                                    ->label('No. Pendaftaran')
                                    ->disabled()
                                    ->dehydrated(),
                                Select::make('user_id')
                                    ->label('Akun Pengguna')
                                    ->relationship('user', 'email')
                                    ->searchable()
                                    ->required(),
                                Select::make('registration_wave_id')
                                    ->label('Gelombang Pendaftaran')
                                    ->options(RegistrationWave::pluck('name', 'id'))
                                    ->required(),
                                Select::make('track')
                                    ->label('Jalur Pendaftaran')
                                    ->options(Registration::TRACKS)
                                    ->default('umum')
                                    ->required(),
                                Select::make('status')
                                    ->label('Status Pendaftaran')
                                    ->options(Registration::STATUSES)
                                    ->required(),
                                TextInput::make('exam_room')
                                    ->label('Ruang Wawancara'),
                                DateTimePicker::make('exam_schedule')
                                    ->label('Jadwal Wawancara')
                                    ->nullable()
                                    ->helperText('Opsional. Kosongkan jika wawancara dilakukan fleksibel saat orang tua & murid hadir di sekolah.'),
                                Textarea::make('verification_notes')
                                    ->label('Catatan Verifikasi Panitia')
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ])->columns(2),
                        Tab::make('Biodata Murid')
                            ->schema([
                                TextInput::make('full_name')->label('Nama Lengkap')->required(),
                                TextInput::make('nisn')->label('NISN')->maxLength(20),
                                TextInput::make('nik')->label('NIK')->maxLength(20),
                                Select::make('gender')
                                    ->label('Jenis Kelamin')
                                    ->options(['L' => 'Laki-laki', 'P' => 'Perempuan']),
                                TextInput::make('birth_place')->label('Tempat Lahir'),
                                DatePicker::make('birth_date')->label('Tanggal Lahir'),
                                TextInput::make('religion')->label('Agama')->default('Islam'),
                                TextInput::make('child_order')->label('Anak Ke-')->numeric(),
                                TextInput::make('siblings_count')->label('Jumlah Saudara')->numeric(),
                                TextInput::make('previous_school')->label('Asal SD/MI'),
                                TextInput::make('previous_school_npsn')->label('NPSN Sekolah Asal'),
                                TextInput::make('previous_school_address')->label('Alamat Asal Sekolah (SD)')->columnSpanFull(),
                                TextInput::make('phone')->label('No. HP / WhatsApp'),
                                TextInput::make('email')->label('Email')->email(),
                            ])->columns(2),
                        Tab::make('Alamat & Zonasi')
                            ->schema([
                                Textarea::make('address')->label('Alamat Lengkap')->rows(2)->columnSpanFull(),
                                TextInput::make('rt_rw')->label('RT / RW'),
                                TextInput::make('kelurahan')->label('Kelurahan / Desa'),
                                TextInput::make('kecamatan')->label('Kecamatan'),
                                TextInput::make('city')->label('Kota / Kabupaten'),
                                TextInput::make('province')->label('Provinsi'),
                                TextInput::make('postal_code')->label('Kode Pos'),
                                TextInput::make('latitude')->label('Latitude')->numeric()->step(0.0000001),
                                TextInput::make('longitude')->label('Longitude')->numeric()->step(0.0000001),
                                TextInput::make('distance_km')->label('Jarak ke Sekolah (km)')->numeric()->suffix('km'),
                            ])->columns(2),
                        Tab::make('Orang Tua / Wali')
                            ->schema([
                                TextInput::make('father_name')->label('Nama Ayah'),
                                TextInput::make('father_age')->label('Usia Ayah')->numeric(),
                                TextInput::make('father_education')->label('Pendidikan Ayah'),
                                TextInput::make('father_job')->label('Pekerjaan Ayah'),
                                TextInput::make('father_income')->label('Penghasilan Ayah / Bln'),
                                TextInput::make('father_phone')->label('No. HP Ayah'),
                                TextInput::make('mother_name')->label('Nama Ibu'),
                                TextInput::make('mother_age')->label('Usia Ibu')->numeric(),
                                TextInput::make('mother_education')->label('Pendidikan Ibu'),
                                TextInput::make('mother_job')->label('Pekerjaan Ibu'),
                                TextInput::make('mother_income')->label('Penghasilan Ibu / Bln'),
                                TextInput::make('mother_phone')->label('No. HP Ibu'),
                                Textarea::make('parent_address')->label('Alamat Orang Tua')->rows(2)->columnSpanFull(),
                                TextInput::make('parent_religion')->label('Agama Orang Tua'),
                                TextInput::make('guardian_name')->label('Nama Wali (opsional)'),
                                TextInput::make('guardian_phone')->label('No. HP Wali'),
                            ])->columns(2),
                        Tab::make('Quisioner & Keterangan')
                            ->schema([
                                TextInput::make('other_school_applied')->label('Mendaftar di SMP/MTs Lain'),
                                TextInput::make('info_source')->label('Sumber Informasi Sekolah'),
                                TextInput::make('dependents_schooling_count')->label('Jumlah Anak Sekolah')->numeric(),
                                TextInput::make('dependents_not_schooling_count')->label('Jumlah Anak Belum Sekolah')->numeric(),
                                Textarea::make('reason_choosing_school')->label('Alasan Memilih SMP Ma\'had Islam')->rows(2)->columnSpanFull(),
                                Textarea::make('expectations')->label('Harapan terhadap SMP Ma\'had Islam')->rows(2)->columnSpanFull(),
                            ])->columns(2),
                        Tab::make('Rapor, Prestasi & Berkas')
                            ->schema([
                                TextInput::make('average_report_score')->label('Rata-rata Nilai Rapor')->numeric(),
                                TextInput::make('quran_juz_memorized')->label('Jumlah Juz Hafalan')->numeric(),
                                Select::make('achievement_level')
                                    ->label('Tingkat Prestasi')
                                    ->options([
                                        'sekolah' => 'Tingkat Sekolah',
                                        'kecamatan' => 'Tingkat Kecamatan',
                                        'kota' => 'Tingkat Kota/Kabupaten',
                                        'provinsi' => 'Tingkat Provinsi',
                                        'nasional' => 'Tingkat Nasional',
                                        'internasional' => 'Tingkat Internasional',
                                    ]),
                                Textarea::make('achievement_description')->label('Deskripsi Prestasi')->rows(2)->columnSpanFull(),
                                Placeholder::make('signed_docs_preview')
                                    ->label('Akses Berkas Private (Signed URL 30 Menit)')
                                    ->content(function (?Registration $record): HtmlString {
                                        if (! $record) {
                                            return new HtmlString('<span class="text-sm text-gray-500">Simpan data terlebih dahulu.</span>');
                                        }
                                        $fields = [
                                            'doc_kk' => 'Kartu Keluarga',
                                            'doc_akta' => 'Akta Kelahiran',
                                            'doc_skl' => 'SKL / Rapor',
                                            'doc_photo' => 'Pas Foto',
                                            'doc_nisn' => 'Kartu NISN',
                                            'doc_achievement' => 'Piagam Prestasi',
                                        ];
                                        $links = [];
                                        foreach ($fields as $field => $label) {
                                            $url = $record->signedDocumentUrl($field);
                                            if ($url) {
                                                $links[] = "<a href=\"{$url}\" target=\"_blank\" class=\"inline-flex items-center px-2.5 py-1 rounded bg-emerald-100 text-emerald-800 text-xs font-medium hover:bg-emerald-200 mr-2 mb-1\">{$label} ↗</a>";
                                            }
                                        }

                                        return new HtmlString($links ? implode('', $links) : '<span class="text-sm text-gray-500">Belum ada berkas diunggah.</span>');
                                    })
                                    ->columnSpanFull(),
                                FileUpload::make('doc_kk')->label('Kartu Keluarga')->disk('local')->directory('registrations/kk'),
                                FileUpload::make('doc_akta')->label('Akta Kelahiran')->disk('local')->directory('registrations/akta'),
                                FileUpload::make('doc_skl')->label('SKL / Rapor')->disk('local')->directory('registrations/skl'),
                                FileUpload::make('doc_photo')->label('Pas Foto')->disk('local')->directory('registrations/photo')->image(),
                                FileUpload::make('doc_achievement')->label('Piagam Prestasi')->disk('local')->directory('registrations/achievement'),
                            ])->columns(2),
                        Tab::make('Wawancara & Kelulusan')
                            ->schema([
                                TextInput::make('selection_score_interview')->label('Nilai Wawancara')->numeric(),
                                TextInput::make('selection_final_score')->label('Nilai Akhir')->numeric(),
                                Textarea::make('selection_notes')->label('Catatan Wawancara')->rows(3)->columnSpanFull(),
                            ])->columns(2),
                    ])->columnSpanFull(),
            ]);
    }
}
