<?php
namespace App\Filament\Resources\BusResource\Pages;
use App\Filament\Resources\BusResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\EditRecord;

// ListBuses.php
class ListBuses extends ListRecords {
    protected static string $resource = BusResource::class;
    protected function getHeaderActions(): array {
        return [Actions\CreateAction::make()->label('Tambah Armada')];
    }
}
