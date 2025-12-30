<?php

namespace App\Filament\Resources\UuidManagement;

use App\Filament\Resources\UuidManagement\Pages\CreateUuidManagement;
use App\Filament\Resources\UuidManagement\Pages\EditUuidManagement;
use App\Filament\Resources\UuidManagement\Pages\ListUuidManagement;
use App\Filament\Resources\UuidManagement\Pages\ViewUuidManagement;
use App\Filament\Resources\UuidManagement\Schemas\UuidManagementForm;
use App\Filament\Resources\UuidManagement\Schemas\UuidManagementInfolist;
use App\Filament\Resources\UuidManagement\Tables\UuidManagementTable;
use App\Models\UuidManagement;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UuidManagementResource extends Resource
{
    protected static ?string $model = UuidManagement::class;

    protected static ?string $navigationLabel = 'UUID';

    protected static \UnitEnum|string|null $navigationGroup = 'UUID Management';
    protected static ?int $navigationSort = 1;




    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return UuidManagementForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return UuidManagementInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UuidManagementTable::configure($table);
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
            'index' => ListUuidManagement::route('/'),
            'create' => CreateUuidManagement::route('/create'),
            'view' => ViewUuidManagement::route('/{record}'),
            'edit' => EditUuidManagement::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
