<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PoResource\Pages;
use App\Models\Po;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PoResource extends Resource
{
    protected static ?string $model = Po::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationLabel = 'PO Bus';
    protected static ?string $modelLabel = 'Perusahaan Otobus';
    protected static ?string $pluralModelLabel = 'Daftar PO Bus';
    protected static ?int $navigationSort = 1;
    protected static bool $shouldRegisterNavigation = false;

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Identitas PO Bus')
                ->description('Informasi dasar Perusahaan Otobus')
                ->schema([
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama PO')
                            ->placeholder('PO Haryanto')
                            ->required()
                            ->maxLength(100)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, Forms\Set $set) =>
                                $set('slug', Str::slug($state))
                            ),

                        Forms\Components\TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->unique(Po::class, 'slug', ignoreRecord: true)
                            ->helperText('Otomatis dari nama PO'),

                        Forms\Components\TextInput::make('code')
                            ->label('Kode PO')
                            ->placeholder('HRY')
                            ->required()
                            ->maxLength(10)
                            ->unique(Po::class, 'code', ignoreRecord: true)
                            ->helperText('Maks 10 huruf kapital'),
                    ]),

                    Forms\Components\TextInput::make('tagline')
                        ->label('Tagline')
                        ->placeholder('Nyaman, Aman & Terpercaya')
                        ->maxLength(200),

                    Forms\Components\Textarea::make('description')
                        ->label('Deskripsi')
                        ->rows(4)
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Media')
                ->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\FileUpload::make('logo')
                            ->label('Logo PO')
                            ->image()
                            ->directory('po/logos')
                            ->imageEditor()
                            ->maxSize(2048),

                        Forms\Components\FileUpload::make('cover_image')
                            ->label('Cover / Banner')
                            ->image()
                            ->directory('po/covers')
                            ->maxSize(5120),
                    ]),
                ]),

            Forms\Components\Section::make('Kontak')
                ->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('phone')
                            ->label('Telepon')
                            ->tel()
                            ->placeholder('021-xxxxxxxx'),

                        Forms\Components\TextInput::make('whatsapp')
                            ->label('WhatsApp')
                            ->placeholder('628xxxxxxxxx'),

                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email(),

                        Forms\Components\TextInput::make('website')
                            ->label('Website')
                            ->url()
                            ->placeholder('https://poharyanto.com'),
                    ]),
                ]),

            Forms\Components\Section::make('Alamat')
                ->schema([
                    Forms\Components\Textarea::make('address')
                        ->label('Alamat Kantor Pusat')
                        ->rows(2),

                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('city')
                            ->label('Kota'),

                        Forms\Components\TextInput::make('province')
                            ->label('Provinsi'),
                    ]),
                ]),

            Forms\Components\Section::make('Status')
                ->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),

                        Forms\Components\Toggle::make('is_verified')
                            ->label('Terverifikasi')
                            ->helperText('PO ini sudah diverifikasi admin'),
                    ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('Logo')
                    ->circular()
                    ->defaultImageUrl(asset('images/po-placeholder.png')),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama PO')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('code')
                    ->label('Kode')
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('city')
                    ->label('Kota')
                    ->searchable(),

                Tables\Columns\TextColumn::make('buses_count')
                    ->label('Armada')
                    ->counts('buses')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('routes_count')
                    ->label('Rute')
                    ->counts('routes')
                    ->badge()
                    ->color('warning'),

                Tables\Columns\TextColumn::make('rating')
                    ->label('Rating')
                    ->formatStateUsing(fn ($state) => "⭐ {$state}")
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_verified')
                    ->label('Verified')
                    ->boolean(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label('Status Aktif'),
                Tables\Filters\TernaryFilter::make('is_verified')->label('Terverifikasi'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('name');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPos::route('/'),
            'create' => Pages\CreatePo::route('/create'),
            'edit'   => Pages\EditPo::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('is_active', true)->count();
    }
}
