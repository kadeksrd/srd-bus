<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ScheduleResource\Pages;
use App\Models\Bus;
use App\Models\Po;
use App\Models\Route;
use App\Models\Schedule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use App\Helpers\Rupiah;

class ScheduleResource extends Resource
{
    protected static ?string $model = Schedule::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Operasional';
    protected static ?string $navigationLabel = 'Jadwal Keberangkatan';
    protected static ?string $modelLabel = 'Jadwal';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        $facilityOptions = collect(config('sipetik.facilities'))
            ->mapWithKeys(fn ($v, $k) => [$k => $v['label']])
            ->toArray();

        $dayOptions = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];

        return $form->schema([

            Forms\Components\Section::make('Informasi Jadwal')
                ->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\Select::make('po_id')
                            ->label('PO Bus')
                            ->options(Po::active()->pluck('name', 'id'))
                            ->required()
                            ->searchable()
                            ->reactive()
                            ->afterStateUpdated(fn (Forms\Set $set) => $set('bus_id', null)),

                        Forms\Components\Select::make('route_id')
                            ->label('Rute')
                            ->options(fn (Forms\Get $get) =>
                                Route::with(['originCity', 'destinationCity'])
                                    ->when($get('po_id'), fn ($q, $id) => $q->where('po_id', $id))
                                    ->active()
                                    ->get()
                                    ->mapWithKeys(fn ($r) => [
                                        $r->id => "{$r->originCity->name} → {$r->destinationCity->name}"
                                    ])
                            )
                            ->required()
                            ->searchable(),
                    ]),

                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\Select::make('bus_id')
                            ->label('Armada Bus')
                            ->options(fn (Forms\Get $get) =>
                                Bus::active()
                                    ->when($get('po_id'), fn ($q, $id) => $q->where('po_id', $id))
                                    ->with('busType')
                                    ->get()
                                    ->mapWithKeys(fn ($b) => [
                                        $b->id => "{$b->name} ({$b->busType->name} - {$b->number_plate})"
                                    ])
                            )
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                $bus = Bus::find($state);
                                if ($bus) {
                                    $set('total_seats', $bus->total_seats);
                                    $set('available_seats', $bus->total_seats);
                                }
                            }),

                        Forms\Components\TextInput::make('po_schedule_code')
                            ->label('Kode Jadwal PO')
                            ->placeholder('HRY-JKT-SMG-2000')
                            ->helperText('Kode internal dari PO (opsional)'),
                    ]),

                    Forms\Components\TextInput::make('slug')
                        ->label('Slug URL')
                        ->required()
                        ->unique(Schedule::class, 'slug', ignoreRecord: true)
                        ->helperText('Contoh: haryanto-jakarta-semarang-2000'),
                ]),

            Forms\Components\Section::make('Waktu Keberangkatan')
                ->schema([
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TimePicker::make('departure_time')
                            ->label('Jam Berangkat')
                            ->required()
                            ->seconds(false),

                        Forms\Components\TimePicker::make('arrival_time')
                            ->label('Jam Tiba')
                            ->required()
                            ->seconds(false),

                        Forms\Components\Select::make('arrival_day_offset')
                            ->label('Tiba Hari Ke-')
                            ->options([
                                0 => 'Hari yang sama',
                                1 => '+1 hari (besok)',
                                2 => '+2 hari',
                            ])
                            ->default(0)
                            ->required(),
                    ]),

                    Forms\Components\TextInput::make('duration_minutes')
                        ->label('Durasi (menit)')
                        ->numeric()
                        ->required()
                        ->suffix('menit')
                        ->helperText('Contoh: 540 = 9 jam'),

                    Forms\Components\CheckboxList::make('operate_days')
                        ->label('Hari Operasi')
                        ->options($dayOptions)
                        ->columns(7)
                        ->helperText('Kosongkan = beroperasi setiap hari')
                        ->gridDirection('row'),
                ]),

            Forms\Components\Section::make('Harga')
                ->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('base_price')
                            ->label('Harga Dasar (Rp)')
                            ->numeric()
                            ->required()
                            ->prefix('Rp')
                            ->placeholder('145000'),

                        Forms\Components\TextInput::make('child_price')
                            ->label('Harga Anak (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->placeholder('100000')
                            ->helperText('Kosongkan jika sama dengan harga dewasa'),
                    ]),
                ]),

            Forms\Components\Section::make('Titik Naik & Turun')
                ->description('Atur boarding dan drop point yang tersedia untuk jadwal ini')
                ->schema([
                    Forms\Components\Repeater::make('boardingPointsData')
                        ->label('Titik Naik (Boarding Points)')
                        ->schema([
                            Forms\Components\Grid::make(3)->schema([
                                Forms\Components\Select::make('boarding_point_id')
                                    ->label('Titik Naik')
                                    ->options(fn (Forms\Get $get) =>
                                        \App\Models\BoardingPoint::active()
                                            ->pluck('name', 'id')
                                    )
                                    ->required()
                                    ->searchable(),

                                Forms\Components\TimePicker::make('pickup_time')
                                    ->label('Jam Jemput')
                                    ->required()
                                    ->seconds(false),

                                Forms\Components\TextInput::make('sort_order')
                                    ->label('Urutan')
                                    ->numeric()
                                    ->default(0),
                            ]),
                        ])
                        ->defaultItems(1)
                        ->addActionLabel('+ Tambah Titik Naik')
                        ->collapsible()
                        ->columnSpanFull(),

                    Forms\Components\Repeater::make('dropPointsData')
                        ->label('Titik Turun (Drop Points)')
                        ->schema([
                            Forms\Components\Grid::make(4)->schema([
                                Forms\Components\Select::make('drop_point_id')
                                    ->label('Titik Turun')
                                    ->options(\App\Models\DropPoint::active()->pluck('name', 'id'))
                                    ->required()
                                    ->searchable(),

                                Forms\Components\TimePicker::make('estimated_arrival_time')
                                    ->label('Estimasi Tiba')
                                    ->required()
                                    ->seconds(false),

                                Forms\Components\Select::make('arrival_day_offset')
                                    ->label('Hari')
                                    ->options([0 => 'Hari sama', 1 => '+1 hari', 2 => '+2 hari'])
                                    ->default(0),

                                Forms\Components\TextInput::make('sort_order')
                                    ->label('Urutan')
                                    ->numeric()
                                    ->default(0),
                            ]),
                        ])
                        ->defaultItems(1)
                        ->addActionLabel('+ Tambah Titik Turun')
                        ->collapsible()
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Fasilitas & Kursi')
                ->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('total_seats')
                            ->label('Total Kursi')
                            ->numeric()
                            ->required(),

                        Forms\Components\TextInput::make('available_seats')
                            ->label('Kursi Tersedia')
                            ->numeric()
                            ->required(),
                    ]),

                    Forms\Components\CheckboxList::make('facilities')
                        ->label('Override Fasilitas (opsional)')
                        ->options($facilityOptions)
                        ->columns(3)
                        ->helperText('Isi hanya jika berbeda dari fasilitas armada'),
                ]),

            Forms\Components\Section::make('Status')
                ->schema([
                    Forms\Components\Toggle::make('is_active')
                        ->label('Aktif')
                        ->default(true),

                    Forms\Components\Textarea::make('notes')
                        ->label('Catatan Jadwal')
                        ->placeholder('Contoh: Jadwal khusus lebaran, tambahan armada')
                        ->rows(2),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('po.name')
                    ->label('PO Bus')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('route.originCity.name')
                    ->label('Asal')
                    ->searchable(),

                Tables\Columns\TextColumn::make('route.destinationCity.name')
                    ->label('Tujuan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('departure_time')
                    ->label('Berangkat')
                    ->formatStateUsing(fn ($state) => substr($state, 0, 5))
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('arrival_time')
                    ->label('Tiba')
                    ->formatStateUsing(fn ($state, $record) =>
                        substr($state, 0, 5) .
                        ($record->arrival_day_offset > 0 ? " (+{$record->arrival_day_offset})" : '')
                    )
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('bus.busType.name')
                    ->label('Kelas')
                    ->badge(),

                Tables\Columns\TextColumn::make('base_price')
                    ->label('Harga')
                    ->formatStateUsing(fn ($state) => Rupiah::format($state))
                    ->sortable(),

                Tables\Columns\TextColumn::make('available_seats')
                    ->label('Kursi Tersedia')
                    ->formatStateUsing(fn ($state, $record) => "{$state}/{$record->total_seats}"),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('po_id')
                    ->label('PO Bus')
                    ->relationship('po', 'name'),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->defaultSort('departure_time');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListSchedules::route('/'),
            'create' => Pages\CreateSchedule::route('/create'),
            'edit'   => Pages\EditSchedule::route('/{record}/edit'),
        ];
    }
}
