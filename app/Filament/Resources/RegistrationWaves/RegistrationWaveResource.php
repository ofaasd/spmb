<?php

namespace App\Filament\Resources\RegistrationWaves;

use App\Filament\Resources\RegistrationWaves\Pages\CreateRegistrationWave;
use App\Filament\Resources\RegistrationWaves\Pages\EditRegistrationWave;
use App\Filament\Resources\RegistrationWaves\Pages\ListRegistrationWaves;
use App\Filament\Resources\RegistrationWaves\Schemas\RegistrationWaveForm;
use App\Filament\Resources\RegistrationWaves\Tables\RegistrationWavesTable;
use App\Models\RegistrationWave;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RegistrationWaveResource extends Resource
{
    protected static ?string $model = RegistrationWave::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $navigationLabel = 'Gelombang Pendaftaran';

    protected static ?string $modelLabel = 'Gelombang';

    protected static ?string $pluralModelLabel = 'Gelombang Pendaftaran';

    protected static string|UnitEnum|null $navigationGroup = 'SPMB & Pendaftaran';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return RegistrationWaveForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RegistrationWavesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRegistrationWaves::route('/'),
            'create' => CreateRegistrationWave::route('/create'),
            'edit' => EditRegistrationWave::route('/{record}/edit'),
        ];
    }
}
