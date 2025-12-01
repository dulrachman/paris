<?php

namespace App\Filament\Resources\PdamTransactionResource\Pages;

use App\Filament\Resources\PdamTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPdamTransaction extends EditRecord
{
    protected static string $resource = PdamTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
}
