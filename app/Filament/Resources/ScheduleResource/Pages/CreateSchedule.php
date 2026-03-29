<?php
namespace App\Filament\Resources\ScheduleResource\Pages;
use App\Filament\Resources\ScheduleResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
class CreateSchedule extends CreateRecord {
    protected static string $resource = ScheduleResource::class;
    protected function getRedirectUrl(): string { return $this->getResource()::getUrl('index'); }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Sync boarding/drop points setelah save
        return $data;
    }
}
