<?php

namespace App\Filament\Resources\RegistrationWaves\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RegistrationWavesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('start_date')
            ->columns([
                TextColumn::make('code')
                    ->label('Kode')
                    ->badge()
                    ->color('primary')
                    ->searchable(),
                TextColumn::make('name')
                    ->label('Nama Gelombang')
                    ->searchable(),
                TextColumn::make('academic_year')
                    ->label('Tahun Ajaran'),
                TextColumn::make('start_date')
                    ->label('Buka')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('end_date')
                    ->label('Tutup')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('quota')
                    ->label('Kuota')
                    ->numeric(),
                TextColumn::make('registrations_count')
                    ->label('Pendaftar')
                    ->counts('registrations'),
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
