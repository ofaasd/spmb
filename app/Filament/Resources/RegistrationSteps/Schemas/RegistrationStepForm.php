<?php

namespace App\Filament\Resources\RegistrationSteps\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RegistrationStepForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Tahapan Pendaftaran')
                    ->schema([
                        TextInput::make('step_number')
                            ->label('Nomor Tahap')
                            ->numeric()
                            ->default(1)
                            ->required(),
                        TextInput::make('title')
                            ->label('Judul Tahapan')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('summary')
                            ->label('Ringkasan Singkat')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        RichEditor::make('content')
                            ->label('Detail Tata Cara (WYSIWYG)')
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'strike',
                                'h2',
                                'h3',
                                'bulletList',
                                'orderedList',
                                'blockquote',
                                'link',
                                'undo',
                                'redo',
                            ])
                            ->columnSpanFull(),
                        Select::make('icon')
                            ->label('Ikon')
                            ->options([
                                'user-plus' => 'Buat Akun',
                                'clipboard-document-list' => 'Isi Formulir',
                                'document-arrow-up' => 'Unggah Berkas',
                                'check-badge' => 'Verifikasi',
                                'academic-cap' => 'Seleksi & Kelulusan',
                            ])
                            ->default('clipboard-document-list'),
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
