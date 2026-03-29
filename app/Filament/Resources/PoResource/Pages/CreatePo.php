<?php
// app/Filament/Resources/PoResource/Pages/CreatePo.php
namespace App\Filament\Resources\PoResource\Pages;
use App\Filament\Resources\PoResource;
use Filament\Resources\Pages\CreateRecord;
class CreatePo extends CreateRecord {
    protected static string $resource = PoResource::class;
    protected function getRedirectUrl(): string { return $this->getResource()::getUrl('index'); }
}
