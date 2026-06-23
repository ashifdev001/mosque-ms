<?php

namespace App\Filament\App\Resources\MadrasaFees;

use App\Filament\App\Resources\MadrasaFees\Pages\CreateMadrasaFee;
use App\Filament\App\Resources\MadrasaFees\Pages\EditMadrasaFee;
use App\Filament\App\Resources\MadrasaFees\Pages\ListMadrasaFees;
use App\Filament\App\Resources\MadrasaFees\Schemas\MadrasaFeeForm;
use App\Filament\App\Resources\MadrasaFees\Tables\MadrasaFeesTable;
use App\Models\MadrasaFee;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MadrasaFeeResource extends Resource
{
    use \App\Filament\Concerns\HasModulePermission;

    protected static ?string $model = MadrasaFee::class;

    protected static ?string $modulePermission = 'manage madrasa';

    protected static string | \UnitEnum | null $navigationGroup = 'Madrasa';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return MadrasaFeeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MadrasaFeesTable::configure($table);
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
            'index' => ListMadrasaFees::route('/'),
            'create' => CreateMadrasaFee::route('/create'),
            'edit' => EditMadrasaFee::route('/{record}/edit'),
        ];
    }
}
