<?php

namespace App\Filament\Resources\TouristDestinationsResource\Pages;

use App\Filament\Resources\TouristDestinationsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTouristDestinations extends EditRecord
{
    protected static string $resource = TouristDestinationsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
