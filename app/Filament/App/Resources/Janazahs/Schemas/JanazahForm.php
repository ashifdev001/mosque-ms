<?php

namespace App\Filament\App\Resources\Janazahs\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class JanazahForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('deceased_name')
                    ->required(),
                TextInput::make('gender'),
                DatePicker::make('date_of_death'),
                DatePicker::make('date_of_burial'),
                TextInput::make('age')
                    ->numeric(),
                TextInput::make('burial_location'),
                TextInput::make('next_of_kin'),
                TextInput::make('contact_phone')
                    ->tel(),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
