<?php

namespace App\Filament\Resources\PlnPascabayarResource\Pages;

use App\Filament\Resources\PlnPascabayarResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPlnPascabayar extends EditRecord
{
    protected static string $resource = PlnPascabayarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
