<?php

namespace App\Filament\Resources\TouristDestinationTransactionsResource\Pages;

use App\Filament\Resources\TouristDestinationTransactionsResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTouristDestinationTransactions extends ListRecords
{
    protected static string $resource = TouristDestinationTransactionsResource::class;

    

    protected function getHeaderActions(): array
    {
        return [
           
        ];
    }
}
