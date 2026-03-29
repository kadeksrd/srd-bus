<?php
namespace App\Filament\Resources\BookingResource\Pages;
use App\Filament\Resources\BookingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ViewRecord;
use Filament\Resources\Pages\EditRecord;

class ListBookings extends ListRecords {
    protected static string $resource = BookingResource::class;
    protected function getHeaderActions(): array { return []; }
}
