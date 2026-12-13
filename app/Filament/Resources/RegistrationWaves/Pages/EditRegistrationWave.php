<?php

namespace App\Filament\Resources\RegistrationWaves\Pages;

use App\Filament\Resources\RegistrationWaves\RegistrationWaveResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRegistrationWave extends EditRecord
{
    protected static string $resource = RegistrationWaveResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
