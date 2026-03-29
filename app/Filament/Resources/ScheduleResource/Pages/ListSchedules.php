<?php
namespace App\Filament\Resources\ScheduleResource\Pages;
use App\Filament\Resources\ScheduleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\EditRecord;

class ListSchedules extends ListRecords {
    protected static string $resource = ScheduleResource::class;
    protected function getHeaderActions(): array {
        return [Actions\CreateAction::make()->label('Tambah Jadwal')];
    }
}
