<?php

namespace App\Filament\Resources\ApiLog\Pages;

use App\Filament\Resources\ApiLog\ApiLogResource;
use Filament\Resources\Pages\ListRecords;

class ListApiLogs extends ListRecords
{
    protected static string $resource = ApiLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No create action since logs are auto-generated
        ];
    }
}
