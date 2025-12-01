<?php

namespace App\Filament\Resources\TvTransactionResource\Pages;

use App\Filament\Resources\TvTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTvTransaction extends EditRecord
{
    protected static string $resource = TvTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
