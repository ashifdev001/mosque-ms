<?php

namespace App\Filament\App\Resources\MadrasaClasses;

use App\Filament\App\Resources\MadrasaClasses\Pages\CreateMadrasaClass;
use App\Filament\App\Resources\MadrasaClasses\Pages\EditMadrasaClass;
use App\Filament\App\Resources\MadrasaClasses\Pages\ListMadrasaClasses;
use App\Filament\App\Resources\MadrasaClasses\Schemas\MadrasaClassForm;
use App\Filament\App\Resources\MadrasaClasses\Tables\MadrasaClassesTable;
use App\Models\MadrasaClass;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MadrasaClassResource extends Resource
{
    use \App\Filament\Concerns\HasModulePermission;

    protected static ?string $model = MadrasaClass::class;

    protected static ?string $modulePermission = 'manage madrasa';

    protected static string | \UnitEnum | null $navigationGroup = 'Madrasa';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return MadrasaClassForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MadrasaClassesTable::configure($table);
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
            'index' => ListMadrasaClasses::route('/'),
            'create' => CreateMadrasaClass::route('/create'),
            'edit' => EditMadrasaClass::route('/{record}/edit'),
        ];
    }
}
