<?php

namespace App\Filament\Resources\DestinationImageResource\Pages;

use App\Filament\Resources\DestinationImageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDestinationImage extends EditRecord
{
    protected static string $resource = DestinationImageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
