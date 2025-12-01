<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Models\PlnNonTagihanListrik;
use Filament\Resources\Components\Tab;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\PlnNonTagihanListrikResource\Pages;
use App\Filament\Resources\PlnNonTagihanListrikResource\RelationManagers;

class PlnNonTagihanListrikResource extends Resource
{
    protected static ?string $model = PlnNonTagihanListrik::class;

    protected static ?string $navigationIcon = 'eos-sell';

    protected static ?string $navigationGroup = 'Transaksi PLN';
    protected static ?string $navigationLabel = 'PLN Non Tagihan Listrik';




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
                TextColumn::make('ref_id')
                    ->searchable(),
                TextColumn::make('nama'),
                TextColumn::make('transaction_name'),
                TextColumn::make('subscriber_id'),
                TextColumn::make('product_code'),
                TextColumn::make('registration_number'),
                TextColumn::make('registration_date'),
                TextColumn::make('nilai_tagihan')
                    ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.')),
                TextColumn::make('total')
                    ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.')),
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
                // Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListPlnNonTagihanListriks::route('/'),
            // 'create' => Pages\CreatePlnNonTagihanListrik::route('/create'),
            // 'edit' => Pages\EditPlnNonTagihanListrik::route('/{record}/edit'),
        ];
    }
}
