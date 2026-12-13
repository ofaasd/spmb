<?php

namespace App\Filament\Exports;

use App\Models\Registration;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class RegistrationExporter extends Exporter
{
    protected static ?string $model = Registration::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('registration_number')->label('No. Pendaftaran'),
            ExportColumn::make('wave.name')->label('Gelombang'),
            ExportColumn::make('track')->label('Jalur'),
            ExportColumn::make('status')->label('Status'),
            ExportColumn::make('full_name')->label('Nama Lengkap'),
            ExportColumn::make('nisn')->label('NISN'),
            ExportColumn::make('nik')->label('NIK'),
            ExportColumn::make('gender')->label('L/P'),
            ExportColumn::make('birth_place')->label('Tempat Lahir'),
            ExportColumn::make('birth_date')->label('Tanggal Lahir'),
            ExportColumn::make('previous_school')->label('Asal Sekolah'),
            ExportColumn::make('phone')->label('No. HP'),
            ExportColumn::make('email')->label('Email'),
            ExportColumn::make('address')->label('Alamat'),
            ExportColumn::make('kecamatan')->label('Kecamatan'),
            ExportColumn::make('distance_km')->label('Jarak Zonasi (km)'),
            ExportColumn::make('father_name')->label('Nama Ayah'),
            ExportColumn::make('mother_name')->label('Nama Ibu'),
            ExportColumn::make('average_report_score')->label('Rata-rata Rapor'),
            ExportColumn::make('quran_juz_memorized')->label('Hafalan (Juz)'),
            ExportColumn::make('selection_score_academic')->label('Nilai Akademik'),
            ExportColumn::make('selection_score_quran')->label('Nilai Al-Quran'),
            ExportColumn::make('selection_score_interview')->label('Nilai Wawancara'),
            ExportColumn::make('selection_final_score')->label('Nilai Akhir'),
            ExportColumn::make('submitted_at')->label('Tanggal Submit'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Ekspor data pendaftar selesai. ' . number_format($export->successful_rows) . ' baris berhasil diekspor.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' baris gagal diekspor.';
        }

        return $body;
    }
}
