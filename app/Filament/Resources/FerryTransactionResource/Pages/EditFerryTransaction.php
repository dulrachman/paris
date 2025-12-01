<?php

namespace App\Filament\Resources\FerryTransactionResource\Pages;

use App\Filament\Resources\FerryTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFerryTransaction extends EditRecord
{
    protected static string $resource = FerryTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
