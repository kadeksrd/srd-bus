<?php

namespace App\Filament\Resources\BusTypeResource\Pages;

use App\Filament\Resources\BusTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBusTypes extends ListRecords
{
    protected static string $resource = BusTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
