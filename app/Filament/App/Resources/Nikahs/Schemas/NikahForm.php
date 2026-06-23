<?php

namespace App\Filament\App\Resources\Nikahs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class NikahForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('groom_name')
                    ->required(),
                TextInput::make('bride_name')
                    ->required(),
                DatePicker::make('nikah_date')
                    ->required(),
                TextInput::make('wali_name'),
                TextInput::make('mahr_amount')
                    ->numeric(),
                TextInput::make('witness1'),
                TextInput::make('witness2'),
                TextInput::make('officiant'),
                TextInput::make('certificate_no'),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
