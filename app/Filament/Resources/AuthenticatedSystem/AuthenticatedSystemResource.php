<?php

namespace App\Filament\Resources\AuthenticatedSystem;

use App\Models\AuthenticatedSystem;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use App\Filament\Resources\AuthenticatedSystem\Pages;
use Filament\Forms;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Tables;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Icon;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Placeholder;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\Filter;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Illuminate\Contracts\Support\Htmlable;

class AuthenticatedSystemResource extends Resource
{
    public static function canViewAny(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    protected static ?string $model = AuthenticatedSystem::class;

    protected static ?string $navigationLabel = 'API Systems';

    protected static \UnitEnum|string|null $navigationGroup = 'API Management';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-key';

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)
            ->components([
                Section::make('System Information')
                    ->schema([
                        Select::make('user_id')
                            ->label('Owner')
                            ->relationship('user', 'name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->helperText('The user who manages this system'),

                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->label('System Name')
                            ->helperText('e.g., "Inventory Management System"'),

                        Textarea::make('description')
                            ->rows(3)
                            ->columnSpanFull()
                            ->label('Description'),
                    ])
                    ->columns(1),

                Section::make('Access Control')
                    ->schema([
                        DateTimePicker::make('expires_at')
                            ->label('Expiration Date')
                            ->helperText('Leave empty for no expiration')
                            ->native(false),

                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true)
                            ->helperText('Enable or disable system access'),

                        TextInput::make('rate_limit')
                            ->numeric()
                            ->default(60)
                            ->required()
                            ->suffix('req/min')
                            ->label('Rate Limit')
                            ->helperText('Requests allowed per minute'),

                        TagsInput::make('allowed_types')
                            ->label('Allowed UUID Types')
                            ->helperText('Leave empty to allow all types, or select specific types')
                            ->suggestions([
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
                            ->hintAction(
                                Action::make('select_all')
                                    ->label('Select All')
                                    ->action(function (Set $set) {
                                        $set('allowed_types', ['usr', 'sys', 'pro', 'org', 'ins', 'acr', 'prv', 'evn', 'vrf']);
                                    })
                            )
                            ->columnSpanFull(),
                    ])
                    ->columns(1),

                Section::make('API Token')
                    ->schema([
                        TextInput::make('api_token')
                            ->label('API Token')
                            ->disabled()
                            ->dehydrated(false)
                            ->helperText('Token is auto-generated on creation')
                            ->visible(fn ($record) => $record !== null),

                        Placeholder::make('token_note')
                            ->content('The API token will be generated automatically when you save this system. Make sure to copy it securely as it cannot be retrieved later.')
                            ->visible(fn ($record) => $record === null),
                    ])
                    ->collapsed()
                    ->visible(fn ($record) => $record !== null),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->description(fn (AuthenticatedSystem $record): string => $record->description ?? ''),

                TextColumn::make('user.name')
                    ->label('Owner')
                    ->searchable()
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                TextColumn::make('expires_at')
                    ->label('Expires')
                    ->dateTime()
                    ->sortable()
                    ->badge()
                    ->color(fn ($state) => $state && $state->isPast() ? 'danger' : 'success')
                    ->formatStateUsing(fn ($state) => $state ? $state->format('Y-m-d H:i') : 'Never'),

                TextColumn::make('uuids_count')
                    ->label('UUIDs')
                    ->counts('uuids')
                    ->sortable(),

                TextColumn::make('last_used_at')
                    ->label('Last Used')
                    ->dateTime()
                    ->sortable()
                    ->since(),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->trueLabel('Active only')
                    ->falseLabel('Inactive only')
                    ->native(false),

                Filter::make('expired')
                    ->query(fn ($query) => $query->where('expires_at', '<', now()))
                    ->label('Expired'),
            ])
            ->actions([
                Action::make('copy_token')
                    ->label('Copy Token')
                    ->icon('heroicon-o-clipboard-document')
                    ->action(function (AuthenticatedSystem $record) {
                        // Token will be copied to clipboard via frontend
                    })
                    ->requiresConfirmation()
                    ->modalHeading('API Token')
                    ->modalDescription(fn (AuthenticatedSystem $record) => 'Token: ' . $record->api_token)
                    ->modalSubmitActionLabel('Close'),

                ViewAction::make(),
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListAuthenticatedSystems::route('/'),
            'create' => Pages\CreateAuthenticatedSystem::route('/create'),
            'view' => Pages\ViewAuthenticatedSystem::route('/{record}'),
            'edit' => Pages\EditAuthenticatedSystem::route('/{record}/edit'),
        ];
    }
}
