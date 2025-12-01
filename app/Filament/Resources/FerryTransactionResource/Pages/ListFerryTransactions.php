<?php

namespace App\Filament\Resources\FerryTransactionResource\Pages;

use Filament\Actions;
use Filament\Resources\Components\Tab;

use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\FerryTransactionResource;

class ListFerryTransactions extends ListRecords
{
    protected static string $resource = FerryTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function getTabs(): array
    {
        return [
            'Lunas' => Tab::make()->modifyQueryUsing(fn(Builder $query) => $query->where('status_transaction', 'paid')),
            'Lunas & Gagal' => Tab::make()->modifyQueryUsing(fn(Builder $query) => $query->where('status_transaction', 'paid_but_failed')),
            'Belum Dibayar' => Tab::make()->modifyQueryUsing(fn(Builder $query) => $query->where('status_transaction', 'pending')),
        ];
    }
}
