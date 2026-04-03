<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BusTypeResource\Pages;
use App\Models\BusType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class BusTypeResource extends Resource
{
    protected static ?string $model = BusType::class;
    protected static ?string $navigationIcon = 'heroicon-o-swatch';
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationLabel = 'Tipe & Kelas Bus';
    protected static ?string $modelLabel = 'Tipe Bus';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Kelas Bus')
                ->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Kelas (Mis: Executive, Sleeper)')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Forms\Set $set, ?string $state) => $set('slug', Str::slug($state))),

                        Forms\Components\TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                    ]),

                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TextInput::make('formatting')
                            ->label('Format Kursi (Mis: 2-2, 2-1, 1-1)')
                            ->maxLength(50),
                            
                        Forms\Components\TextInput::make('total_seats')
                            ->label('Total Kursi Default')
                            ->numeric()
                            ->required(),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true)
                            ->inline(false),
                    ]),

                    Forms\Components\Textarea::make('description')
                        ->label('Deskripsi Tipe Bus')
                        ->rows(3),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Kelas Bus')
                    ->searchable()
                    ->weight('bold'),
                    
                Tables\Columns\TextColumn::make('formatting')
                    ->label('Format/Layout')
                    ->badge()
                    ->color('info'),
                    
                Tables\Columns\TextColumn::make('total_seats')
                    ->label('Total Kursi')
                    ->numeric()
                    ->sortable()
                    ->suffix(' Kursi'),
                    
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label('Status Aktif'),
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
            'index' => Pages\ListBusTypes::route('/'),
            'create' => Pages\CreateBusType::route('/create'),
            'edit' => Pages\EditBusType::route('/{record}/edit'),
        ];
    }
}
