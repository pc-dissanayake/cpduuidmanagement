<?php

namespace App\Filament\Resources\UuidManagement\Pages;

use App\Filament\Resources\UuidManagement\UuidManagementResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUuidManagement extends ListRecords
{
    protected static string $resource = UuidManagementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
