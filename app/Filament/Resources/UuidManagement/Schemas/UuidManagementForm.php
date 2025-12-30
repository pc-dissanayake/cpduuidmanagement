<?php

namespace App\Filament\Resources\UuidManagement\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\CodeEditor;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class UuidManagementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->columns(1)
            ->components([
                Select::make('type')
                    ->options([
                        'usr' => 'User',
                        'sys' => 'System',
                        'pro' => 'Professional Body',
                        'org' => 'Organization',
                        'ins' => 'Institution',
                        'acr' => 'Accreditation Body',
                        'prv' => 'CPD Provider',
                        'evn' => 'CPD Event',
                        'vrf' => 'Verification',
                    ])
                    ->required()
                    ->default('usr'),

                CodeEditor::make('payload')
                    ->label('JSON Payload (Optional)')
                    ->helperText('Additional data to store with this UUID'),

                TextInput::make('id')
                    ->label('UUID')
                    ->visible(fn ($record) => $record !== null)
                    ->disabled()
                    ->dehydrated(),
                
                TextInput::make('id_without_hyphen')
                    ->label('UUID (Without Hyphens)')
                    ->visible(fn ($record) => $record !== null)
                    ->disabled()
                    ->dehydrated(),
                
                TextInput::make('full_id')
                    ->label('Full ID (with hyphens)')
                    ->visible(fn ($record) => $record !== null)
                    ->disabled()
                    ->dehydrated(),
                
                TextInput::make('full_id_without_hyphen')
                    ->label('Full ID (without hyphens)')
                    ->visible(fn ($record) => $record !== null)
                    ->disabled()
                    ->dehydrated(),
                
                TextInput::make('locked')
                    ->label('Locked')
                    ->visible(fn ($record) => $record !== null)
                    ->disabled()
                    ->dehydrated(),
            ]);
    }
}
