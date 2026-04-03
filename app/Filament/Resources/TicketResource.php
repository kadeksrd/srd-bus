<?php

namespace App\Filament\Resources;

use App\Enums\TicketStatus;
use App\Filament\Resources\TicketResource\Pages;
use App\Models\Ticket;
use App\Helpers\Rupiah;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;
    protected static ?string $navigationIcon = 'heroicon-o-ticket';
    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?string $navigationLabel = 'Pemesanan';
    protected static ?string $modelLabel = 'Ticket';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Info Ticket')
                ->schema([
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TextInput::make('code')->label('Kode Ticket')->disabled(),
                        Forms\Components\TextInput::make('status')->label('Status')->disabled(),
                        Forms\Components\TextInput::make('source')->label('Sumber')->disabled(),
                    ]),
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('contact_name')->label('Nama Pemesan'),
                        Forms\Components\TextInput::make('contact_phone')->label('Telepon'),
                        Forms\Components\TextInput::make('contact_email')->label('Email'),
                        Forms\Components\TextInput::make('contact_whatsapp')->label('WhatsApp'),
                    ]),
                    Forms\Components\Textarea::make('admin_notes')
                        ->label('Catatan Admin')
                        ->rows(3),
                ]),
        ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Detail Pemesanan')
                ->schema([
                    Infolists\Components\Grid::make(3)->schema([
                        Infolists\Components\TextEntry::make('code')
                            ->label('Kode Ticket')
                            ->weight('bold')
                            ->copyable(),

                        Infolists\Components\TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn ($state) => $state->label())
                            ->color(fn ($state) => $state->color()),

                        Infolists\Components\TextEntry::make('total_amount')
                            ->label('Total Bayar')
                            ->formatStateUsing(fn ($state) => Rupiah::format($state))
                            ->weight('bold'),
                    ]),
                ]),

            Infolists\Components\Section::make('Perjalanan')
                ->schema([
                    Infolists\Components\Grid::make(2)->schema([

                        Infolists\Components\TextEntry::make('travel_date')
                            ->label('Tanggal Berangkat')
                            ->date('l, d F Y'),
                        Infolists\Components\TextEntry::make('departure_time')
                            ->label('Jam Berangkat'),
                        Infolists\Components\TextEntry::make('stop.name')
                            ->label('Titik Naik'),
                        Infolists\Components\TextEntry::make('stop.name')
                            ->label('Titik Turun'),
                        Infolists\Components\TextEntry::make('seats_label')
                            ->label('Nomor Kursi'),
                    ]),
                ]),

            Infolists\Components\Section::make('Data Pemesan')
                ->schema([
                    Infolists\Components\Grid::make(2)->schema([
                        Infolists\Components\TextEntry::make('contact_name')->label('Nama'),
                        Infolists\Components\TextEntry::make('contact_phone')->label('Telepon'),
                        Infolists\Components\TextEntry::make('contact_email')->label('Email'),
                        Infolists\Components\TextEntry::make('contact_whatsapp')->label('WhatsApp'),
                    ]),
                ]),

            Infolists\Components\Section::make('Harga')
                ->schema([
                    Infolists\Components\Grid::make(3)->schema([
                        Infolists\Components\TextEntry::make('subtotal')
                            ->label('Subtotal')
                            ->formatStateUsing(fn ($state) => Rupiah::format($state)),
                        Infolists\Components\TextEntry::make('service_fee')
                            ->label('Biaya Layanan')
                            ->formatStateUsing(fn ($state) => Rupiah::format($state)),
                        Infolists\Components\TextEntry::make('discount')
                            ->label('Diskon')
                            ->formatStateUsing(fn ($state) => Rupiah::format($state)),
                    ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->copyable()
                    ->weight('bold')
                    ->fontFamily('mono'),



                Tables\Columns\TextColumn::make('contact_name')
                    ->label('Pemesan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('travel_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('departure_time')
                    ->label('Jam')
                    ->formatStateUsing(fn ($state) => substr($state, 0, 5)),

                Tables\Columns\TextColumn::make('passenger_count')
                    ->label('Penumpang')
                    ->suffix(' org'),

                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing(fn ($state) => Rupiah::format($state))
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state->label())
                    ->color(fn ($state) => match($state) {
                        TicketStatus::Pending   => 'warning',
                        TicketStatus::Confirmed => 'success',
                        TicketStatus::Cancelled => 'danger',
                        TicketStatus::Expired   => 'gray',
                        TicketStatus::Completed => 'info',
                        default                  => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(collect(TicketStatus::cases())
                        ->mapWithKeys(fn ($c) => [$c->value => $c->label()])
                        ->toArray()),



                Tables\Filters\Filter::make('travel_date')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('until')->label('Sampai Tanggal'),
                    ])
                    ->query(fn ($query, array $data) => $query
                        ->when($data['from'], fn ($q) => $q->whereDate('travel_date', '>=', $data['from']))
                        ->when($data['until'], fn ($q) => $q->whereDate('travel_date', '<=', $data['until']))
                    ),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('confirm')
                    ->label('Konfirmasi')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Ticket $record) => $record->status === TicketStatus::Pending)
                    ->requiresConfirmation()
                    ->action(fn (Ticket $record) => $record->markAsConfirmed()),

                Tables\Actions\Action::make('cancel')
                    ->label('Batalkan')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Ticket $record) => $record->status->isCancellable())
                    ->requiresConfirmation()
                    ->action(fn (Ticket $record) => $record->markAsCancelled('Dibatalkan oleh admin')),
                    
                Tables\Actions\Action::make('print')
                    ->label('Cetak PDF')
                    ->icon('heroicon-o-printer')
                    ->color('gray')
                    ->url(fn (Ticket $record) => route('filament.admin.resources.tickets.print', $record))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListTickets::route('/'),
            'view'   => Pages\ViewTicket::route('/{record}'),
            'edit'   => Pages\EditTicket::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', TicketStatus::Pending)->count() ?: null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'warning';
    }
}
