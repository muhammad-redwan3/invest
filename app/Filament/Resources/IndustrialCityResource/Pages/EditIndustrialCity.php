<?php

namespace App\Filament\Resources\IndustrialCityResource\Pages;

use App\Filament\Resources\IndustrialCityResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIndustrialCity extends EditRecord
{
    protected static string $resource = IndustrialCityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
