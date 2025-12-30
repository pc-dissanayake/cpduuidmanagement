<?php

namespace App\Filament\Resources\AuthenticatedSystem\Pages;

use App\Filament\Resources\AuthenticatedSystem\AuthenticatedSystemResource;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateAuthenticatedSystem extends CreateRecord
{
    protected static string $resource = AuthenticatedSystemResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->getRecord()]);
    }

    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('System Created')
            ->body('The API token has been generated. Make sure to copy it securely.');
    }
}
