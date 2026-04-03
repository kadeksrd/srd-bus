<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RouteResource\Pages;
use App\Models\Route;
use App\Models\City;
use App\Models\Po;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RouteResource extends Resource
{
    protected static ?string $model = Route::class;
    protected static ?string $navigationIcon = 'heroicon-o-map';
    protected static ?string $navigationGroup = 'Operasional';
    protected static ?string $navigationLabel = 'Rute & Trayek';
    protected static ?string $modelLabel = 'Rute';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Trayek')
                ->schema([
                    Forms\Components\Hidden::make('po_id')
                        ->default(fn () => \App\Models\Po::first()?->id ?? 1),
                        
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\Select::make('origin_city_id')
                            ->label('Kota Asal')
                            ->options(City::pluck('name', 'id'))
                            ->required()
                            ->searchable(),

                        Forms\Components\Select::make('destination_city_id')
                            ->label('Kota Tujuan')
                            ->options(City::pluck('name', 'id'))
                            ->required()
                            ->searchable(),
                    ]),

                    Forms\Components\TextInput::make('distance_km')
                        ->label('Jarak (KM)')
                        ->numeric()
                        ->suffix('KM'),

                    Forms\Components\Toggle::make('is_active')
                        ->label('Status Aktif')
                        ->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([


                Tables\Columns\TextColumn::make('originCity.name')
                    ->label('Asal')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('destinationCity.name')
                    ->label('Tujuan')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('distance_km')
                    ->label('Jarak')
                    ->suffix(' KM')
                    ->sortable(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),
            ])
            ->filters([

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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRoutes::route('/'),
            'create' => Pages\CreateRoute::route('/create'),
            'edit' => Pages\EditRoute::route('/{record}/edit'),
        ];
    }
}
