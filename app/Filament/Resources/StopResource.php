<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StopResource\Pages;
use App\Models\Stop;
use App\Models\City;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StopResource extends Resource
{
    protected static ?string $model = Stop::class;
    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    protected static ?string $navigationGroup = 'Operasional';
    protected static ?string $navigationLabel = 'Titik Naik/Turun (Stops)';
    protected static ?string $modelLabel = 'Titik Stop';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Titik Stop')
                ->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\Select::make('city_id')
                            ->label('Kota')
                            ->options(City::pluck('name', 'id'))
                            ->required()
                            ->searchable(),
                            
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Titik/Terminal')
                            ->placeholder('Terminal Pulo Gebang')
                            ->required()
                            ->maxLength(255),
                    ]),

                    Forms\Components\TextInput::make('short_name')
                        ->label('Singkatan (Opsional)')
                        ->placeholder('Pulo Gebang')
                        ->maxLength(255),

                    Forms\Components\Select::make('type')
                        ->label('Tipe Stop')
                        ->options([
                            'terminal' => 'Terminal',
                            'agen' => 'Agen/Pool',
                            'rest_area' => 'Rest Area',
                            'pelabuhan' => 'Pelabuhan',
                            'other' => 'Lainnya',
                        ])
                        ->required(),

                    Forms\Components\Textarea::make('address')
                        ->label('Alamat Lengkap')
                        ->rows(2),

                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\Toggle::make('is_boarding')
                            ->label('Bisa Naik (Boarding)')
                            ->default(true),
                            
                        Forms\Components\Toggle::make('is_dropoff')
                            ->label('Bisa Turun (Dropoff)')
                            ->default(true),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true),
                    ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('city.name')
                    ->label('Kota')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Titik')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->colors([
                        'primary' => 'terminal',
                        'success' => 'agen',
                        'warning' => 'rest_area',
                        'danger' => 'pelabuhan',
                        'gray' => 'other',
                    ]),

                Tables\Columns\IconColumn::make('is_boarding')
                    ->label('Naik')
                    ->boolean(),

                Tables\Columns\IconColumn::make('is_dropoff')
                    ->label('Turun')
                    ->boolean(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('city_id')
                    ->label('Filter Kota')
                    ->relationship('city', 'name'),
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
            'index' => Pages\ListStops::route('/'),
            'create' => Pages\CreateStop::route('/create'),
            'edit' => Pages\EditStop::route('/{record}/edit'),
        ];
    }
}
