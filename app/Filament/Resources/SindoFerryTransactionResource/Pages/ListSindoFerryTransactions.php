<?php

namespace App\Filament\Resources\SindoFerryTransactionResource\Pages;

use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;

use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\SindoFerryTransactionResource;

class ListSindoFerryTransactions extends ListRecords
{
    protected static string $resource = SindoFerryTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'Lunas' => Tab::make()->modifyQueryUsing(fn(Builder $query) => $query->where('transaction_status', 'paid')),
            'Lunas & Gagal' => Tab::make()->modifyQueryUsing(fn(Builder $query) => $query->where('transaction_status', 'paid_but_failed')),
            'Belum Dibayar' => Tab::make()->modifyQueryUsing(fn(Builder $query) => $query->where('transaction_status', 'pending')),
        ];
    }
}
