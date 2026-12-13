<?php

namespace App\Filament\Widgets;

use App\Models\Registration;
use App\Models\RegistrationWave;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SpmbStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $total = Registration::where('status', '!=', 'draft')->count();
        $pending = Registration::whereIn('status', ['submitted', 'revision_needed'])->count();
        $verified = Registration::where('status', 'verified')->count();
        $accepted = Registration::where('status', 'accepted')->count();
        $activeWaves = RegistrationWave::where('is_active', true)->count();

        return [
            Stat::make('Total Pendaftar Masuk', $total)
                ->description("{$activeWaves} gelombang aktif")
                ->color('primary'),
            Stat::make('Menunggu Verifikasi', $pending)
                ->description('Perlu pemeriksaan berkas')
                ->color('warning'),
            Stat::make('Terverifikasi (Siap Wawancara)', $verified)
                ->description('Siap mengikuti wawancara')
                ->color('info'),
            Stat::make('Murid Diterima', $accepted)
                ->description('Lulus seleksi SPMB')
                ->color('success'),
        ];
    }
}
