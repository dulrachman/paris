<?php

namespace App\Filament\Resources\TrainTransactionResource\Pages;

use App\Filament\Resources\TrainTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTrainTransaction extends EditRecord
{
    protected static string $resource = TrainTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
