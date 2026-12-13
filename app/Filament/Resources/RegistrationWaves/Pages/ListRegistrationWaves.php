<?php

namespace App\Filament\Resources\RegistrationWaves\Pages;

use App\Filament\Resources\RegistrationWaves\RegistrationWaveResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRegistrationWaves extends ListRecords
{
    protected static string $resource = RegistrationWaveResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
