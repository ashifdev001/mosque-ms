<?php

namespace App\Filament\App\Resources\Nikahs;

use App\Filament\App\Resources\Nikahs\Pages\CreateNikah;
use App\Filament\App\Resources\Nikahs\Pages\EditNikah;
use App\Filament\App\Resources\Nikahs\Pages\ListNikahs;
use App\Filament\App\Resources\Nikahs\Schemas\NikahForm;
use App\Filament\App\Resources\Nikahs\Tables\NikahsTable;
use App\Models\Nikah;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class NikahResource extends Resource
{
    use \App\Filament\Concerns\HasModulePermission;

    protected static ?string $model = Nikah::class;

    protected static ?string $modulePermission = 'manage nikah';

    protected static string | \UnitEnum | null $navigationGroup = 'Services';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return NikahForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NikahsTable::configure($table);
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
            'index' => ListNikahs::route('/'),
            'create' => CreateNikah::route('/create'),
            'edit' => EditNikah::route('/{record}/edit'),
        ];
    }
}
