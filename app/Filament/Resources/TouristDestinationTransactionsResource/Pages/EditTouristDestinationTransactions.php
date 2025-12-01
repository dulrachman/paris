<?php

namespace App\Filament\Resources\TouristDestinationTransactionsResource\Pages;

use App\Filament\Resources\TouristDestinationTransactionsResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTouristDestinationTransactions extends EditRecord
{
    protected static string $resource = TouristDestinationTransactionsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Pastikan relasi `tourist` dimuat
        $this->record->load('tourist');
        return $data;
    }
}
