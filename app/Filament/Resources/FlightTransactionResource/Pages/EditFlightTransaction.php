<?php

namespace App\Filament\Resources\FlightTransactionResource\Pages;

use App\Filament\Resources\FlightTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFlightTransaction extends EditRecord
{
    protected static string $resource = FlightTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
}
