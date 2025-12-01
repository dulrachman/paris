<?php

namespace App\Filament\Resources\TouristDestinationsResource\Pages;

use App\Filament\Resources\TouristDestinationsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTouristDestinations extends ListRecords
{
    protected static string $resource = TouristDestinationsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
