<?php

namespace App\Filament\Resources\PgnTransactionResource\Pages;

use App\Filament\Resources\PgnTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPgnTransaction extends EditRecord
{
    protected static string $resource = PgnTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
