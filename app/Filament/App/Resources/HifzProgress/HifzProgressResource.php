<?php

namespace App\Filament\App\Resources\HifzProgress;

use App\Filament\App\Resources\HifzProgress\Pages\CreateHifzProgress;
use App\Filament\App\Resources\HifzProgress\Pages\EditHifzProgress;
use App\Filament\App\Resources\HifzProgress\Pages\ListHifzProgress;
use App\Filament\App\Resources\HifzProgress\Schemas\HifzProgressForm;
use App\Filament\App\Resources\HifzProgress\Tables\HifzProgressTable;
use App\Models\HifzProgress;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class HifzProgressResource extends Resource
{
    use \App\Filament\Concerns\HasModulePermission;

    protected static ?string $model = HifzProgress::class;

    protected static ?string $modulePermission = 'manage madrasa';

    protected static string | \UnitEnum | null $navigationGroup = 'Madrasa';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return HifzProgressForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HifzProgressTable::configure($table);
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
            'index' => ListHifzProgress::route('/'),
            'create' => CreateHifzProgress::route('/create'),
            'edit' => EditHifzProgress::route('/{record}/edit'),
        ];
    }
}
