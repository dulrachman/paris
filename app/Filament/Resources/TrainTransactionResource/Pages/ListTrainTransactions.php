<?php

namespace App\Filament\Resources\TrainTransactionResource\Pages;

use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\TrainTransactionResource;

class ListTrainTransactions extends ListRecords
{
    protected static string $resource = TrainTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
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
