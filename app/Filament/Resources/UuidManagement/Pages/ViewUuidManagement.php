<?php

namespace App\Filament\Resources\UuidManagement\Pages;

use App\Filament\Resources\UuidManagement\UuidManagementResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewUuidManagement extends ViewRecord
{
    protected static string $resource = UuidManagementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
