<?php

namespace App\Filament\Resources\PlnNonTagihanListrikResource\Pages;

use App\Filament\Resources\PlnNonTagihanListrikResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPlnNonTagihanListrik extends EditRecord
{
    protected static string $resource = PlnNonTagihanListrikResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
}
