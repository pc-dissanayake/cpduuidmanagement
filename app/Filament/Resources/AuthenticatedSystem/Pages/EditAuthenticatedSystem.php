<?php

namespace App\Filament\Resources\AuthenticatedSystem\Pages;

use App\Filament\Resources\AuthenticatedSystem\AuthenticatedSystemResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAuthenticatedSystem extends EditRecord
{
    protected static string $resource = AuthenticatedSystemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
