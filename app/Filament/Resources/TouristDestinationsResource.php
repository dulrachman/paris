<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Models\DestinationCategory;
use App\Models\TouristDestinations;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\TouristDestinationsResource\Pages;
use App\Filament\Resources\TouristDestinationsResource\RelationManagers;

class TouristDestinationsResource extends Resource
{
    protected static ?string $model = TouristDestinations::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    protected static ?string $navigationGroup = 'Tour Destination';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('')
                    ->tabs([
                        Tab::make('Destination Data')
                            ->schema([
                                Section::make('Tourist Destination Data')
                                    ->description('Silahkan isi data dibawah ini untuk membuat destinasi turis')
                                    ->schema([
                                        TextInput::make('destination_name')
                                            ->required(),
                                        Select::make('destination_category_id')
                                            ->label('Destination Category')
                                            ->options(DestinationCategory::all()->pluck('category_name', 'id'))
                                            ->searchable(),
                                        TextInput::make('city')
                                            ->required(),
                                        Textarea::make('embed_gmap')
                                            ->label('Embed Google Maps')
                                            ->rows(4)
                                            ->placeholder('<iframe src="..."></iframe>')
                                            ->required(),
                                        TextInput::make('minimum_total_tourist')
                                            ->required(),
                                        TextInput::make('days')
                                            ->required(),
                                        TextInput::make('ratings'),
                                        TextInput::make('discount'),
                                    ])->columnSpan(2),
                                Section::make('')
                                    ->description('Silahkan Masukkan Gambar Destinasi Wisata')
                                    ->schema([
                                        FileUpload::make('destination_img')
                                            ->required()
                                            ->disk('public')
                                            ->directory('img/destinasi/')
                                            ->image()
                                            ->imageEditor()

                                    ]),
                            ])->columns(2),
                        Tab::make('Destination (Desc/Rundown/Include)')
                            ->schema([
                                RichEditor::make('desc')
                                    ->required(),
                                RichEditor::make('rundown')
                                    ->required(),
                                RichEditor::make('include')
                                    ->required(),
                            ]),
                        Tab::make('Pricing')
                            ->schema([
                                Section::make('Tentukan Harga')
                                    ->description('Silahkan Tentukan Harga Berdasarkan Kategori')
                                    ->schema([
                                        Group::make()
                                            ->schema([
                                                TextInput::make('price_adult')
                                                    ->minValue(1)
                                                    ->required()
                                                    ->numeric()
                                                    ->label('Harga Tiket Dewasa'),
                                                TextInput::make('total_adult_ticket')
                                                    ->minValue(1)
                                                    ->required()
                                                    ->numeric()
                                                    ->label('Jumlah Tiket Tersedia (Dewasa)'),
                                            ])->columns(2),
                                        Group::make()
                                            ->schema([
                                                TextInput::make('price_child')
                                                    ->required()
                                                    ->minValue(1)
                                                    ->numeric()
                                                    ->label('Harga Tiket Anak'),
                                                TextInput::make('total_child_ticket')
                                                    ->minValue(1)
                                                    ->required()
                                                    ->numeric()
                                                    ->label('Jumlah Tiket Tersedia (Anak)')
                                            ])->columns(2),
                                        Group::make()
                                            ->schema([
                                                TextInput::make('price_infant')
                                                    ->minValue(1)
                                                    ->required()
                                                    ->numeric()
                                                    ->label('Harga Tiket Bayi'),
                                                TextInput::make('total_infant_ticket')
                                                    ->minValue(1)
                                                    ->required()
                                                    ->numeric()
                                                    ->label('Jumlah Tiket Tersedia (Bayi)'),
                                            ])->columns(2),
                                    ])->columnSpan(2),
                            ])->columns(2),
                    ])->columnSpan(2)
            ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('destination_name')
                    ->searchable(),
                ImageColumn::make('destination_img')
                    ->label('Foto')
                    ->height(100)
                    ->width(100),
                TextColumn::make('city'),
                TextColumn::make('ratings'),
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
            'index' => Pages\ListTouristDestinations::route('/'),
            'create' => Pages\CreateTouristDestinations::route('/create'),
            'edit' => Pages\EditTouristDestinations::route('/{record}/edit'),
        ];
    }
}
