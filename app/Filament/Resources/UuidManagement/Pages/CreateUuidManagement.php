<?php

namespace App\Filament\Resources\UuidManagement\Pages;

use App\Filament\Resources\UuidManagement\UuidManagementResource;
use App\Http\Controllers\UuidController;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateUuidManagement extends CreateRecord
{
    protected static string $resource = UuidManagementResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        return UuidController::create($data['type'], false);
    }
}
