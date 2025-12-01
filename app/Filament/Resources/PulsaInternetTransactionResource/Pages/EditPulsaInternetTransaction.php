<?php

namespace App\Filament\Resources\PulsaInternetTransactionResource\Pages;

use App\Filament\Resources\PulsaInternetTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPulsaInternetTransaction extends EditRecord
{
    protected static string $resource = PulsaInternetTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
