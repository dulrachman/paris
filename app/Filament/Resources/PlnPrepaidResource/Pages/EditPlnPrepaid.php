<?php

namespace App\Filament\Resources\PlnPrepaidResource\Pages;

use App\Filament\Resources\PlnPrepaidResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPlnPrepaid extends EditRecord
{
    protected static string $resource = PlnPrepaidResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
