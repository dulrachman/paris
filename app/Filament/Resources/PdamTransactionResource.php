<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PdamTransactionResource\Pages;
use App\Filament\Resources\PdamTransactionResource\RelationManagers;
use App\Models\PdamTransaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PdamTransactionResource extends Resource
{
    protected static ?string $model = PdamTransaction::class;

    protected static ?string $navigationIcon = 'ionicon-water-sharp';
    protected static ?string $navigationGroup = 'PPOB Transaction';
    protected static ?string $navigationLabel = 'PDAM';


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
                TextColumn::make('id')->searchable(),
                TextColumn::make('idpel'),
                TextColumn::make('product_code'),
                TextColumn::make('ref_id')
                    ->searchable(),
                TextColumn::make('nama'),
                TextColumn::make('details.periode')
                    ->label('Periode'),
                TextColumn::make('details.pemakaian')
                    ->label('Pemakaian'),
                TextColumn::make('details.meter_awal')
                    ->label('Meter Awal'),
                TextColumn::make('details.meter_akhir')
                    ->label('Meter Akhir'),
                TextColumn::make('details.alamat')
                    ->label('Alamat'),
                TextColumn::make('details.nilai_tagihan')
                    ->label('Nilai Tagihan')
                    ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.')),
                TextColumn::make('details.penalty')
                    ->label('Penalty')
                    ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.')),
                TextColumn::make('details.tagihan_lain')
                    ->label('Tagihan lain')
                    ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.')),
                TextColumn::make('details.admin')
                    ->label('Biaya Admin')
                    ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.')),
                TextColumn::make('details.total')
                    ->label('Total')
                    ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.')),
                TextColumn::make('details.tarif')
                    ->label('Tarif'),
                TextColumn::make('alamat'),
                TextColumn::make('details.fee')->label('fee'),
                TextColumn::make('transaction_status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'paid_but_failed' => 'warning',
                        'paid' => 'success',
                        'pending' => 'danger',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'paid_but_failed' => 'Lunas Namun Gagal',
                        'paid' => 'Lunas',
                        'pending' => 'Belum Dibayar',
                        'failed' => 'Gagal',
                        default => $state,
                    })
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
            'index' => Pages\ListPdamTransactions::route('/'),
            // 'create' => Pages\CreatePdamTransaction::route('/create'),
            // 'edit' => Pages\EditPdamTransaction::route('/{record}/edit'),
        ];
    }
}
