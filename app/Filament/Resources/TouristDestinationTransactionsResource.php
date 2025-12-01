<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Doctrine\DBAL\Query;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Placeholder;
use App\Models\TouristDestinationTransactions;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\TouristDestinationTransactionsResource\Pages;
use App\Filament\Resources\TouristDestinationTransactionsResource\RelationManagers;

class TouristDestinationTransactionsResource extends Resource
{
    protected static ?string $model = TouristDestinationTransactions::class;
    protected static ?string $navigationLabel = 'All Tour Order Transaction';
    protected static ?string $navigationIcon = 'iconpark-transactionorder';
    protected static ?string $navigationGroup = 'Tour Destination';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Tabs')
                    ->tabs([
                        Tabs\Tab::make('Main Info')
                            ->schema([
                                Section::make('Tourist Data')
                                    ->schema([
                                        TextInput::make('contact_person_name')
                                            ->disabledOn('edit'),
                                        TextInput::make('email')
                                            ->disabledOn('edit'),
                                        TextInput::make('contact')
                                            ->disabledOn('edit'),
                                        TextInput::make('total_price')
                                            ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.') . ',-')
                                            ->disabledOn('edit'),
                                        TextInput::make('adult_tourist')
                                            ->disabledOn('edit'),
                                        TextInput::make('child_tourist')
                                            ->disabledOn('edit'),
                                        TextInput::make('infant_tourist')
                                            ->disabledOn('edit'),
                                        TextInput::make('string_date')
                                            ->disabledOn('edit'),
                                        TextInput::make('destination_name')
                                            ->formatStateUsing(fn($state, $record) => $record->destination?->destination_name)
                                            ->disabledOn('edit')
                                    ])->columns(2)
                            ]),
                        Tabs\Tab::make('All Tourist')
                            ->schema([
                                Repeater::make('tourist')
                                    ->relationship()
                                    ->label('Daftar Pengunjung')
                                    ->schema([
                                        TextInput::make('name')->label('Nama')->disabled(),
                                        TextInput::make('age')->label('Umur')->disabled()
                                            ->formatStateUsing(fn($state) => $state . ' Tahun'),
                                        TextInput::make('category')->label('Kategori')->disabled(),
                                    ])
                                    ->columns(3)
                                    ->addable(false)
                                    ->disabled() // ⛔️ Semua field di dalam repeater jadi tidak bisa diubah,
                            ])
                    ])->columnSpan(2)
            ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn($query) => $query->orderBy('created_at', 'DESC'))
            ->columns([
                TextColumn::make('contact'),
                TextColumn::make('contact_person_name')
                    ->searchable(),
                TextColumn::make('tourist_destination_name'),
                TextColumn::make('total_price')
                    ->formatStateUsing(fn($state) => 'Rp.' . number_format($state, 0, '', '.') . ',-'),
                TextColumn::make('status_transaction')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'paid' => 'success',
                        'pending' => 'danger',
                        'hold' => 'warning',
                        'fail' => 'danger',
                        'expired' => 'danger',
                    }),
                TextColumn::make('string_date')
                    ->label('Tanggal'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListTouristDestinationTransactions::route('/'),
            'create' => Pages\CreateTouristDestinationTransactions::route('/create'),
            'edit' => Pages\EditTouristDestinationTransactions::route('/{record}/edit'),
        ];
    }
}
