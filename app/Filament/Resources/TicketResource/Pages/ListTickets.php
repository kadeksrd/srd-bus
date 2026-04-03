<?php
namespace App\Filament\Resources\TicketResource\Pages;
use App\Filament\Resources\TicketResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ViewRecord;
use Filament\Resources\Pages\EditRecord;

class ListTickets extends ListRecords {
    protected static string $resource = TicketResource::class;
    protected function getHeaderActions(): array { return []; }
}
