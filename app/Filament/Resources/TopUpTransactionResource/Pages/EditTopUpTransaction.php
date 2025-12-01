<?php

namespace App\Filament\Resources\TopUpTransactionResource\Pages;

use App\Filament\Resources\TopUpTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTopUpTransaction extends EditRecord
{
    protected static string $resource = TopUpTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
}
