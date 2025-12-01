<?php

namespace App\Filament\Resources\TvTransactionResource\Pages;

use App\Filament\Resources\TvTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTvTransactions extends ListRecords
{
    protected static string $resource = TvTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
