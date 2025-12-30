<?php

namespace App\Filament\Resources\AuthenticatedSystem\Pages;

use App\Filament\Resources\AuthenticatedSystem\AuthenticatedSystemResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAuthenticatedSystems extends ListRecords
{
    protected static string $resource = AuthenticatedSystemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
