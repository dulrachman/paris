<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PulsaInternetTransactionResource\Pages;
use App\Filament\Resources\PulsaInternetTransactionResource\RelationManagers;
use App\Models\PulsaInternetTransaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PulsaInternetTransactionResource extends Resource
{
    protected static ?string $model = PulsaInternetTransaction::class;
    protected static ?string $navigationGroup = 'Transaksi Top Up';
    protected static ?string $navigationLabel = 'Pulsa & Internet';
    protected static ?string $navigationIcon = 'ionicon-phone-portrait-outline';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('product_id'),
                TextColumn::make('msisdn')
                    ->label('Nomor Hp'),
                TextColumn::make('nominal'),
                TextColumn::make('provider'),
                TextColumn::make('trxID')
                    ->searchable(),
                TextColumn::make('VoucherSN'),
                TextColumn::make('total_price'),
                TextColumn::make('transaction_status'),
            ])
            ->filters([
                //
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPulsaInternetTransactions::route('/'),
            // 'create' => Pages\CreatePulsaInternetTransaction::route('/create'),
            // 'edit' => Pages\EditPulsaInternetTransaction::route('/{record}/edit'),
        ];
    }
}
