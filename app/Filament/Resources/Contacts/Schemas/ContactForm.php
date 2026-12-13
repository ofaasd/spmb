<?php

namespace App\Filament\Resources\Contacts\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kontak & Lokasi')
                    ->schema([
                        TextInput::make('label')
                            ->label('Label / Nama Kantor')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('address')
                            ->label('Alamat Lengkap')
                            ->required()
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('phone')
                            ->label('Telepon')
                            ->tel()
                            ->maxLength(40),
                        TextInput::make('whatsapp')
                            ->label('Nomor WhatsApp (awalan 62)')
                            ->placeholder('6281234567890')
                            ->maxLength(40),
                        TextInput::make('email')
                            ->label('Email Resmi')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('operational_hours')
                            ->label('Jam Layanan')
                            ->placeholder('Senin - Sabtu, 07.30 - 14.00 WIB')
                            ->maxLength(255),
                        TextInput::make('google_maps_embed')
                            ->label('Link Google Maps')
                            ->url()
                            ->placeholder('https://maps.app.goo.gl/...')
                            ->columnSpanFull(),
                    ])->columns(2),
                Section::make('Media Sosial & Status')
                    ->schema([
                        TextInput::make('instagram_url')->label('Instagram URL')->url(),
                        TextInput::make('youtube_url')->label('YouTube URL')->url(),
                        TextInput::make('facebook_url')->label('Facebook URL')->url(),
                        TextInput::make('website_url')->label('Website URL')->url(),
                        Toggle::make('is_primary')
                            ->label('Kontak Utama')
                            ->default(true),
                        Toggle::make('is_active')
                            ->label('Aktif Ditampilkan')
                            ->default(true),
                    ])->columns(2),
            ]);
    }
}
