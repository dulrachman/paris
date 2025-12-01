<?php

namespace App\Filament\Resources\FlightTransactionResource\Pages;

use Filament\Actions;
use Filament\Resources\Components\Tab;

use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\FlightTransactionResource;

class ListFlightTransactions extends ListRecords
{
    protected static string $resource = FlightTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
    
        ];
    }

    public function getTabs(): array
    {
        return [
            'Lunas' => Tab::make()->modifyQueryUsing(fn (Builder $query) => $query->where('status','lunas')),
            'Belum Dibayar' => Tab::make()->modifyQueryUsing(fn (Builder $query) => $query->where('status','belum_dibayar')),
        ];
    }
}
