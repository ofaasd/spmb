<?php

namespace App\Filament\Resources\SchoolProfiles\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SchoolProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Sekolah')
                    ->schema([
                        TextInput::make('school_name')
                            ->label('Nama Sekolah')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('npsn')
                            ->label('NPSN')
                            ->maxLength(30),
                        TextInput::make('accreditation')
                            ->label('Akreditasi')
                            ->maxLength(20),
                        TextInput::make('academic_year')
                            ->label('Tahun Ajaran Aktif')
                            ->default('2027/2028')
                            ->required()
                            ->maxLength(20),
                        TextInput::make('tagline')
                            ->label('Tagline / Motto')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        FileUpload::make('logo')
                            ->label('Logo Sekolah')
                            ->disk('public')
                            ->directory('school')
                            ->image(),
                        FileUpload::make('banner_image')
                            ->label('Banner Profil Sekolah')
                            ->disk('public')
                            ->directory('school')
                            ->image(),
                        Toggle::make('is_active')
                            ->label('Profil Aktif')
                            ->default(true),
                    ])->columns(2),
                Section::make('Kepala Sekolah & Sambutan')
                    ->schema([
                        TextInput::make('principal_name')
                            ->label('Nama Kepala Sekolah')
                            ->maxLength(255),
                        FileUpload::make('principal_photo')
                            ->label('Foto Kepala Sekolah')
                            ->disk('public')
                            ->directory('school')
                            ->image(),
                        RichEditor::make('principal_greeting')
                            ->label('Sambutan Kepala Sekolah')
                            ->columnSpanFull(),
                    ])->columns(2),
                Section::make('Visi, Misi, Sejarah, Fasilitas & Prestasi')
                    ->schema([
                        RichEditor::make('vision')->label('Visi Sekolah'),
                        RichEditor::make('mission')->label('Misi Sekolah'),
                        RichEditor::make('history')->label('Sejarah Singkat'),
                        RichEditor::make('facilities')->label('Fasilitas Sekolah'),
                        RichEditor::make('achievements')->label('Prestasi Unggulan'),
                    ]),
                Section::make('Koordinat Sekolah & Zonasi')
                    ->description('Titik koordinat ini dipakai untuk kalkulasi jarak Haversine rumah calon murid.')
                    ->schema([
                        TextInput::make('latitude')
                            ->label('Latitude Sekolah')
                            ->numeric()
                            ->step(0.0000001),
                        TextInput::make('longitude')
                            ->label('Longitude Sekolah')
                            ->numeric()
                            ->step(0.0000001),
                        TextInput::make('max_zoning_distance_km')
                            ->label('Maksimum Jarak Zonasi (km)')
                            ->numeric()
                            ->default(10)
                            ->suffix('km'),
                    ])->columns(3),
            ]);
    }
}
