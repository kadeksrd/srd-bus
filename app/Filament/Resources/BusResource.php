<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BusResource\Pages;
use App\Models\Bus;
use App\Models\BusType;
use App\Models\Po;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BusResource extends Resource
{
    protected static ?string $model = Bus::class;
    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationLabel = 'Armada Bus';
    protected static ?string $modelLabel = 'Bus';
    protected static ?string $pluralModelLabel = 'Daftar Armada';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        $facilityOptions = collect(config('sipetik.facilities'))
            ->mapWithKeys(fn ($v, $k) => [$k => $v['label']])
            ->toArray();

        return $form->schema([

            Forms\Components\Section::make('Data Armada')
                ->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\Select::make('po_id')
                            ->label('PO Bus')
                            ->options(Po::active()->pluck('name', 'id'))
                            ->required()
                            ->searchable(),

                        Forms\Components\Select::make('bus_type_id')
                            ->label('Tipe Bus')
                            ->options(BusType::active()->pluck('name', 'id'))
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                $type = BusType::find($state);
                                if ($type) {
                                    $set('total_seats', $type->total_seats);
                                }
                            }),
                    ]),

                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Armada')
                            ->placeholder('Executive 07')
                            ->required(),

                        Forms\Components\TextInput::make('number_plate')
                            ->label('Nomor Polisi')
                            ->placeholder('B 1234 ABC')
                            ->required(),
                    ]),

                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TextInput::make('brand')
                            ->label('Merek')
                            ->placeholder('Mercedes-Benz'),

                        Forms\Components\TextInput::make('model')
                            ->label('Model')
                            ->placeholder('OH 1521'),

                        Forms\Components\TextInput::make('manufacture_year')
                            ->label('Tahun Pembuatan')
                            ->placeholder('2022')
                            ->numeric()
                            ->minValue(1990)
                            ->maxValue((int) date('Y') + 1),
                    ]),
                ]),

            Forms\Components\Section::make('Fasilitas')
                ->schema([
                    Forms\Components\CheckboxList::make('facilities')
                        ->label('Fasilitas Tersedia')
                        ->options($facilityOptions)
                        ->columns(3)
                        ->gridDirection('row'),
                ]),

            Forms\Components\Section::make('Foto Armada')
                ->schema([
                    Forms\Components\FileUpload::make('images')
                        ->label('Foto Bus')
                        ->image()
                        ->multiple()
                        ->reorderable()
                        ->directory('buses/photos')
                        ->maxFiles(10)
                        ->maxSize(3072),
                ]),

            Forms\Components\Section::make('Status')
                ->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\Select::make('status')
                            ->label('Status Armada')
                            ->options([
                                'active'      => 'Aktif',
                                'maintenance' => 'Servis / Maintenance',
                                'inactive'    => 'Tidak Aktif',
                            ])
                            ->default('active')
                            ->required(),

                        Forms\Components\TextInput::make('total_seats')
                            ->label('Total Kursi')
                            ->numeric()
                            ->required(),
                    ]),

                    Forms\Components\Textarea::make('notes')
                        ->label('Catatan')
                        ->rows(2),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('images')
                    ->label('')
                    ->getStateUsing(fn ($record) => $record->images[0] ?? null)
                    ->square()
                    ->defaultImageUrl(asset('images/bus-placeholder.png')),

                Tables\Columns\TextColumn::make('po.name')
                    ->label('PO Bus')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Armada')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('number_plate')
                    ->label('Nomor Polisi')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('busType.name')
                    ->label('Tipe')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('brand')
                    ->label('Merek')
                    ->formatStateUsing(fn ($state, $record) => "{$state} {$record->model}"),

                Tables\Columns\TextColumn::make('total_seats')
                    ->label('Kursi')
                    ->suffix(' kursi'),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'active',
                        'warning' => 'maintenance',
                        'danger'  => 'inactive',
                    ])
                    ->formatStateUsing(fn ($state) => match($state) {
                        'active'      => 'Aktif',
                        'maintenance' => 'Maintenance',
                        'inactive'    => 'Tidak Aktif',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('po_id')
                    ->label('PO Bus')
                    ->relationship('po', 'name'),

                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active'      => 'Aktif',
                        'maintenance' => 'Maintenance',
                        'inactive'    => 'Tidak Aktif',
                    ]),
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
            'index'  => Pages\ListBuses::route('/'),
            'create' => Pages\CreateBus::route('/create'),
            'edit'   => Pages\EditBus::route('/{record}/edit'),
        ];
    }
}
