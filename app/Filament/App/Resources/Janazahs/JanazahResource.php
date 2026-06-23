<?php

namespace App\Filament\App\Resources\Janazahs;

use App\Filament\App\Resources\Janazahs\Pages\CreateJanazah;
use App\Filament\App\Resources\Janazahs\Pages\EditJanazah;
use App\Filament\App\Resources\Janazahs\Pages\ListJanazahs;
use App\Filament\App\Resources\Janazahs\Schemas\JanazahForm;
use App\Filament\App\Resources\Janazahs\Tables\JanazahsTable;
use App\Models\Janazah;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class JanazahResource extends Resource
{
    use \App\Filament\Concerns\HasModulePermission;

    protected static ?string $model = Janazah::class;

    protected static ?string $modulePermission = 'manage janazah';

    protected static string | \UnitEnum | null $navigationGroup = 'Services';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return JanazahForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JanazahsTable::configure($table);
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
            'index' => ListJanazahs::route('/'),
            'create' => CreateJanazah::route('/create'),
            'edit' => EditJanazah::route('/{record}/edit'),
        ];
    }
}
