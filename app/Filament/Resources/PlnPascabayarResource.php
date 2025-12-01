<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PlnPascabayarResource\Pages;
use App\Filament\Resources\PlnPascabayarResource\RelationManagers;
use App\Models\PlnPascabayar;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PlnPascabayarResource extends Resource
{
    protected static ?string $model = PlnPascabayar::class;

    protected static ?string $navigationIcon = 'hugeicons-electric-tower-02';

    protected static ?string $navigationGroup = 'Transaksi PLN';
    protected static ?string $navigationLabel = 'PLN Pasca Bayar';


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
                TextColumn::make('ref_id'),
                TextColumn::make('subscriber_id'),
                TextColumn::make('nama'),
                TextColumn::make('tarif'),
                TextColumn::make('daya'),
                TextColumn::make('lembar_tagihan_total'),
                TextColumn::make('lembar_tagihan'),
                TextColumn::make('periode'),
                TextColumn::make('nilai_tagihan')
                ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.')),
                TextColumn::make('denda')
                ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.')),
                TextColumn::make('admin')
                ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.')),
                TextColumn::make('total')
                ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.')),
                TextColumn::make('product_code'),
                TextColumn::make('transaction_status')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'paid' => 'Lunas',
                        'paid_but_failed' => 'Lunas & Gagal',
                        'pending' => 'Belum Dibayar',
                    })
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
            'index' => Pages\ListPlnPascabayars::route('/'),
            // 'create' => Pages\CreatePlnPascabayar::route('/create'),
            // 'edit' => Pages\EditPlnPascabayar::route('/{record}/edit'),
        ];
    }
}
