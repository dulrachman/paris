<?php

namespace App\Filament\Resources\TopUpTransactionResource\Pages;

use App\Filament\Resources\TopUpTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTopUpTransaction extends CreateRecord
{
    protected static string $resource = TopUpTransactionResource::class;
}
