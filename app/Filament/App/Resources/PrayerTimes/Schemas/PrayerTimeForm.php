<?php

namespace App\Filament\App\Resources\PrayerTimes\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class PrayerTimeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('date')
                    ->required(),
                TimePicker::make('fajr'),
                TimePicker::make('dhuhr'),
                TimePicker::make('asr'),
                TimePicker::make('maghrib'),
                TimePicker::make('isha'),
                TimePicker::make('jumuah'),
            ]);
    }
}
