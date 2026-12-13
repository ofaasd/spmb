<?php

namespace App\Filament\Resources\Slideshows\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SlideshowForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Konten Slide')
                    ->schema([
                        TextInput::make('badge_text')
                            ->label('Teks Badge')
                            ->placeholder('Contoh: Pendaftaran Dibuka')
                            ->maxLength(100),
                        TextInput::make('title')
                            ->label('Judul Utama')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('subtitle')
                            ->label('Subjudul / Deskripsi Singkat')
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Gambar Banner')
                            ->disk('public')
                            ->directory('slideshows')
                            ->image()
                            ->imageEditor()
                            ->maxSize(3072)
                            ->helperText('Disarankan rasio 16:9 (maks. 3 MB).')
                            ->columnSpanFull(),
                    ])->columns(2),
                Section::make('Tombol Aksi & Pengaturan')
                    ->schema([
                        TextInput::make('cta_text')
                            ->label('Teks Tombol CTA')
                            ->placeholder('Contoh: Daftar Sekarang')
                            ->maxLength(100),
                        TextInput::make('cta_url')
                            ->label('Link Tujuan CTA')
                            ->placeholder('Contoh: /daftar atau /profil')
                            ->maxLength(255),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Aktif Ditampilkan')
                            ->default(true),
                    ])->columns(2),
            ]);
    }
}
