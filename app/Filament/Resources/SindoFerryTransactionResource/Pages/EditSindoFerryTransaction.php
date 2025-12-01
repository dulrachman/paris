<?php

namespace App\Filament\Resources\SindoFerryTransactionResource\Pages;

use App\Filament\Resources\SindoFerryTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSindoFerryTransaction extends EditRecord
{
    protected static string $resource = SindoFerryTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
}
