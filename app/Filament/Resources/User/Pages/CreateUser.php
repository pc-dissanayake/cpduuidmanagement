<?php

namespace App\Filament\Resources\User\Pages;

use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Random password as it's not managed here
        $data['password'] = bcrypt(Str::random(32));
        
        return $data;
    }
}
