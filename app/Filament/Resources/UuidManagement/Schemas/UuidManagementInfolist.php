<?php

namespace App\Filament\Resources\UuidManagement\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;

class UuidManagementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('UUID Identification')
                    ->schema([
                        TextEntry::make('id')
                            ->label('UUID (Standard)')
                            ->copyable(),
                        
                        TextEntry::make('id_without_hyphen')
                            ->label('UUID (Hex/Short)')
                            ->copyable(),
                        
                        TextEntry::make('full_id')
                            ->label('Human Readable ID')
                            ->copyable(),
                        
                        TextEntry::make('type')
                            ->label('Type')
                            ->badge(),
                    ])
                    ->columns(2),

                Section::make('Data & Metadata')
                    ->schema([
                        TextEntry::make('payload')
                            ->label('Payload JSON')
                            ->formatStateUsing(fn ($state) => json_encode($state, JSON_PRETTY_PRINT))
                            ->columnSpanFull()
                            ->placeholder('No payload data'),
                        
                        TextEntry::make('created_at')
                            ->label('Created At')
                            ->since(),
                    ]),
            ]);
    }
}
