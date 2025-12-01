<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\DestinationImage;
use Filament\Resources\Resource;
use App\Models\TouristDestinations;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\FileUpload;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\DestinationImageResource\Pages;
use App\Filament\Resources\DestinationImageResource\RelationManagers;

class DestinationImageResource extends Resource
{
    protected static ?string $model = DestinationImage::class;

    protected static ?string $navigationIcon = 'bi-image-fill';
    protected static ?string $navigationGroup = 'Tour Destination';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Destination Images')
                    ->description('Silahkan tambahkan beberapa gambar sekaligus')
                    ->schema([
                        Select::make('tourist_destination_id')
                            ->required()
                            ->label('Select Tourist Destination')
                            ->options(TouristDestinations::all()->pluck('destination_name', 'id'))
                            ->searchable(),
                        FileUpload::make('image')
                            ->multiple()
                            ->required()
                            ->disk('public')
                            ->directory('img/destinasi')
                            ->visibility('public')
                            ->image()
                            ->imageEditor()

                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('destination.destination_name')
                    ->searchable(),
                ImageColumn::make('image')
                    ->label('Image')
                    ->width(200)
                    ->height(200)
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListDestinationImages::route('/'),
            'create' => Pages\CreateDestinationImage::route('/create'),
            'edit' => Pages\EditDestinationImage::route('/{record}/edit'),
        ];
    }
}
