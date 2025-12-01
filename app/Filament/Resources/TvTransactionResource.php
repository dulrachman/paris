<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TvTransactionResource\Pages;
use App\Filament\Resources\TvTransactionResource\RelationManagers;
use App\Models\TvTransaction;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TvTransactionResource extends Resource
{
    protected static ?string $model = TvTransaction::class;
    protected static ?string $navigationGroup = 'PPOB Transaction';
    protected static ?string $navigationLabel = 'TV';
    protected static ?string $navigationIcon = 'heroicon-o-tv';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('transaction_status')
                    ->options([
                        'pending' => 'Pending',
                        'paid_but_failed' => 'Paid But Failed',
                        'Paid' => 'Paid',
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name'),
                TextColumn::make('id_pel'),
                TextColumn::make('nama'),
                TextColumn::make('reff'),
                TextColumn::make('jumlah_tagihan'),
                TextColumn::make('product_code'),
                TextColumn::make('ref_id'),
                TextColumn::make('total_tagihan')
                    ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.')),
                TextColumn::make('transaction_status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {

                        'paid_but_failed' => 'warning',
                        'paid' => 'success',
                        'pending' => 'danger',
                    }),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListTvTransactions::route('/'),
            // 'create' => Pages\CreateTvTransaction::route('/create'),
            'edit' => Pages\EditTvTransaction::route('/{record}/edit'),
        ];
    }
}
