<?php

namespace App\Filament\Resources\RegistrationSteps;

use App\Filament\Resources\RegistrationSteps\Pages\CreateRegistrationStep;
use App\Filament\Resources\RegistrationSteps\Pages\EditRegistrationStep;
use App\Filament\Resources\RegistrationSteps\Pages\ListRegistrationSteps;
use App\Filament\Resources\RegistrationSteps\Schemas\RegistrationStepForm;
use App\Filament\Resources\RegistrationSteps\Tables\RegistrationStepsTable;
use App\Models\RegistrationStep;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class RegistrationStepResource extends Resource
{
    protected static ?string $model = RegistrationStep::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNumberedList;

    protected static ?string $navigationLabel = 'Tata Cara Pendaftaran';

    protected static ?string $modelLabel = 'Tata Cara';

    protected static ?string $pluralModelLabel = 'Tata Cara Pendaftaran';

    protected static string|UnitEnum|null $navigationGroup = 'Konten Website';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return RegistrationStepForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RegistrationStepsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRegistrationSteps::route('/'),
            'create' => CreateRegistrationStep::route('/create'),
            'edit' => EditRegistrationStep::route('/{record}/edit'),
        ];
    }
}
