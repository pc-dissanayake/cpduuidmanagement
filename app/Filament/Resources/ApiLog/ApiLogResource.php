<?php

namespace App\Filament\Resources\ApiLog;

use App\Models\ApiLog;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use App\Filament\Resources\ApiLog\Pages;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Actions\ViewAction;
use Illuminate\Contracts\Support\Htmlable;

class ApiLogResource extends Resource
{
    public static function canViewAny(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    protected static ?string $model = ApiLog::class;

    protected static ?string $navigationLabel = 'API Logs';

    protected static \UnitEnum|string|null $navigationGroup = 'API Management';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-document-text';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Time')
                    ->dateTime()
                    ->sortable()
                    ->searchable(),

                TextColumn::make('authenticatedSystem.name')
                    ->label('System')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Unauthorized')
                    ->description(fn (ApiLog $record): ?string => $record->ip_address),

                TextColumn::make('method')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'GET' => 'info',
                        'POST' => 'success',
                        'PUT', 'PATCH' => 'warning',
                        'DELETE' => 'danger',
                        default => 'gray',
                    })
                    ->searchable(),

                TextColumn::make('endpoint')
                    ->searchable()
                    ->limit(40),

                TextColumn::make('response_status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state >= 200 && $state < 300 => 'success',
                        $state >= 300 && $state < 400 => 'info',
                        $state >= 400 && $state < 500 => 'warning',
                        $state >= 500 => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('uuid_generated')
                    ->label('UUID')
                    ->copyable()
                    ->placeholder('—')
                    ->limit(20)
                    ->searchable(),

                TextColumn::make('execution_time_ms')
                    ->label('Time')
                    ->suffix(' ms')
                    ->sortable()
                    ->color(fn ($state): string => match (true) {
                        $state > 1000 => 'danger',
                        $state > 500 => 'warning',
                        default => 'success',
                    }),
            ])
            ->filters([
                SelectFilter::make('authenticated_system_id')
                    ->label('System')
                    ->relationship('authenticatedSystem', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('method')
                    ->options([
                        'GET' => 'GET',
                        'POST' => 'POST',
                        'PUT' => 'PUT',
                        'PATCH' => 'PATCH',
                        'DELETE' => 'DELETE',
                    ]),

                SelectFilter::make('response_status')
                    ->label('Status')
                    ->options([
                        '200' => '200 OK',
                        '201' => '201 Created',
                        '401' => '401 Unauthorized',
                        '403' => '403 Forbidden',
                        '404' => '404 Not Found',
                        '500' => '500 Server Error',
                    ]),

                Filter::make('slow_requests')
                    ->label('Slow Requests (>1000ms)')
                    ->query(fn ($query) => $query->where('execution_time_ms', '>', 1000)),
            ])
            ->actions([
                ViewAction::make(),
            ])
            ->defaultSort('created_at', 'desc')
            ->poll('30s'); // Auto-refresh every 30 seconds
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListApiLogs::route('/'),
            'view' => Pages\ViewApiLog::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return false; // Logs are auto-generated, no manual creation
    }

    public static function canEdit($record): bool
    {
        return false; // Logs are read-only
    }

    public static function canDelete($record): bool
    {
        return false; // Logs should not be deleted
    }
}
