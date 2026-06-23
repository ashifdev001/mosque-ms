<?php

namespace App\Filament\App\Resources\PrayerTimes;

use App\Filament\App\Resources\PrayerTimes\Pages\CreatePrayerTime;
use App\Filament\App\Resources\PrayerTimes\Pages\EditPrayerTime;
use App\Filament\App\Resources\PrayerTimes\Pages\ListPrayerTimes;
use App\Filament\App\Resources\PrayerTimes\Schemas\PrayerTimeForm;
use App\Filament\App\Resources\PrayerTimes\Tables\PrayerTimesTable;
use App\Models\PrayerTime;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PrayerTimeResource extends Resource
{
    use \App\Filament\Concerns\HasModulePermission;

    protected static ?string $model = PrayerTime::class;

    protected static ?string $modulePermission = 'manage prayer-times';

    protected static string | \UnitEnum | null $navigationGroup = 'Worship';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PrayerTimeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PrayerTimesTable::configure($table);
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
            'index' => ListPrayerTimes::route('/'),
            'create' => CreatePrayerTime::route('/create'),
            'edit' => EditPrayerTime::route('/{record}/edit'),
        ];
    }
}
