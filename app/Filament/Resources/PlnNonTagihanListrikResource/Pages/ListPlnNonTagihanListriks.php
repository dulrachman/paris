<?php

namespace App\Filament\Resources\PlnNonTagihanListrikResource\Pages;

use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\PlnNonTagihanListrikResource;
use Illuminate\Database\Eloquent\Builder;

class ListPlnNonTagihanListriks extends ListRecords
{
    protected static string $resource = PlnNonTagihanListrikResource::class;
    protected static ?string $title = 'PLN Non Tagihan Listrik';
    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make(),
            'Lunas' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('transaction_status', 'paid')),
            'Lunas & Gagal' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('transaction_status', 'paid_but_failed')),
            'Pending' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('transaction_status', 'pending')),
        ];
    }
}
