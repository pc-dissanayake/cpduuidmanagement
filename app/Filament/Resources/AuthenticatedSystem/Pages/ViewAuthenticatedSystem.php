<?php

namespace App\Filament\Resources\AuthenticatedSystem\Pages;

use App\Filament\Resources\AuthenticatedSystem\AuthenticatedSystemResource;
use Filament\Actions;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class ViewAuthenticatedSystem extends ViewRecord
{
    protected static string $resource = AuthenticatedSystemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('System Information')
                    ->schema([
                        TextEntry::make('name')
                            ->label('System Name'),
                        
                        TextEntry::make('user.name')
                            ->label('Owner'),
                        
                        TextEntry::make('description')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('API Access')
                    ->schema([
                        TextEntry::make('api_token')
                            ->label('API Token')
                            ->copyable()
                            ->copyMessage('Token copied!')
                            ->copyMessageDuration(2000)
                            ->columnSpanFull(),
                        
                        IconEntry::make('is_active')
                            ->label('Status')
                            ->boolean()
                            ->trueIcon('heroicon-o-check-circle')
                            ->falseIcon('heroicon-o-x-circle')
                            ->trueColor('success')
                            ->falseColor('danger'),
                        
                        TextEntry::make('expires_at')
                            ->label('Expires')
                            ->dateTime()
                            ->badge()
                            ->color(fn ($state) => $state && $state->isPast() ? 'danger' : 'success'),
                        
                        TextEntry::make('rate_limit')
                            ->label('Rate Limit')
                            ->suffix(' req/min'),
                    ])
                    ->columns(3),

                Section::make('Permissions')
                    ->schema([
                        TextEntry::make('allowed_types')
                            ->label('Allowed UUID Types')
                            ->badge()
                            ->placeholder('All types allowed')
                            ->columnSpanFull(),
                    ]),

                Section::make('Usage Statistics')
                    ->schema([
                        TextEntry::make('uuids_count')
                            ->label('Total UUIDs Generated')
                            ->state(fn ($record) => $record->uuids()->count()),
                        
                        TextEntry::make('apiLogs_count')
                            ->label('Total API Requests')
                            ->state(fn ($record) => $record->apiLogs()->count()),
                        
                        TextEntry::make('last_used_at')
                            ->label('Last Used')
                            ->dateTime()
                            ->since(),
                        
                        TextEntry::make('created_at')
                            ->label('Created')
                            ->dateTime(),
                    ])
                    ->columns(2),
            ]);
    }
}
