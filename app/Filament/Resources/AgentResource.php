<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AgentResource\Pages;
use App\Models\Agent;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AgentResource extends Resource
{
    protected static ?string $model = Agent::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Manajemen Keagenan';
    protected static ?string $navigationLabel = 'Agen & Cabang';
    protected static ?string $modelLabel = 'Agen';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Agen')
                ->description('Kelola detail agen, kantor cabang, dan titik penjemputan')
                ->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Agen (Titik Penjemputan / Kantor)')
                            ->required()
                            ->maxLength(255),
                            
                        Forms\Components\TextInput::make('phone')
                            ->label('Kontak Person / Telepon')
                            ->tel()
                            ->required()
                            ->maxLength(255),
                    ]),

                    Forms\Components\Textarea::make('address')
                        ->label('Alamat Kantor Cabang')
                        ->required()
                        ->rows(3),

                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('commission_rate')
                            ->label('Persentase Komisi (%)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->default(0)
                            ->required(),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true)
                            ->inline(false),
                    ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Agen')
                    ->searchable()
                    ->weight('bold'),
                    
                Tables\Columns\TextColumn::make('phone')
                    ->label('Kontak Person / Telepon')
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('address')
                    ->label('Lokasi Cabang')
                    ->limit(50),
                    
                Tables\Columns\TextColumn::make('commission_rate')
                    ->label('Komisi')
                    ->suffix('%')
                    ->sortable(),
                    
                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Status'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif')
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
            'index' => Pages\ListAgents::route('/'),
            'create' => Pages\CreateAgent::route('/create'),
            'edit' => Pages\EditAgent::route('/{record}/edit'),
        ];
    }
}
