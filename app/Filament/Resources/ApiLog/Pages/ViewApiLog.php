<?php

namespace App\Filament\Resources\ApiLog\Pages;

use App\Filament\Resources\ApiLog\ApiLogResource;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class ViewApiLog extends ViewRecord
{
    protected static string $resource = ApiLogResource::class;

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Request Information')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Timestamp')
                            ->dateTime(),
                        
                        TextEntry::make('authenticatedSystem.name')
                            ->label('System')
                            ->placeholder('Unauthorized Request'),
                        
                        TextEntry::make('method')
                            ->badge(),
                        
                        TextEntry::make('endpoint')
                            ->columnSpanFull(),
                        
                        TextEntry::make('ip_address')
                            ->label('Client IP'),
                        
                        TextEntry::make('execution_time_ms')
                            ->label('Execution Time')
                            ->suffix(' ms'),
                    ])
                    ->columns(3),

                Section::make('Request Data')
                    ->schema([
                        TextEntry::make('request_data')
                            ->label('')
                            ->formatStateUsing(fn ($state) => json_encode($state, JSON_PRETTY_PRINT))
                            ->columnSpanFull()
                            ->placeholder('No request data'),
                    ])
                    ->collapsed(),

                Section::make('Request Headers')
                    ->schema([
                        TextEntry::make('request_headers')
                            ->label('')
                            ->formatStateUsing(fn ($state) => json_encode($state, JSON_PRETTY_PRINT))
                            ->columnSpanFull()
                            ->placeholder('No headers'),
                    ])
                    ->collapsed(),

                Section::make('Response')
                    ->schema([
                        TextEntry::make('response_status')
                            ->label('Status Code')
                            ->badge()
                            ->color(fn (int $state): string => match (true) {
                                $state >= 200 && $state < 300 => 'success',
                                $state >= 400 && $state < 500 => 'warning',
                                $state >= 500 => 'danger',
                                default => 'gray',
                            }),
                        
                        TextEntry::make('uuid_generated')
                            ->label('UUID Generated')
                            ->copyable()
                            ->placeholder('None'),
                        
                        TextEntry::make('response_data')
                            ->label('Response Body')
                            ->formatStateUsing(fn ($state) => json_encode($state, JSON_PRETTY_PRINT))
                            ->columnSpanFull()
                            ->placeholder('No response data'),
                    ])
                    ->columns(2),
            ]);
    }
}
