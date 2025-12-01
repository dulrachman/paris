<?php

namespace App\Filament\Resources\PbbTransactionResource\Pages;

use App\Filament\Resources\PbbTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPbbTransaction extends EditRecord
{
    protected static string $resource = PbbTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
