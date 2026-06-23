<?php

namespace App\Filament\App\Resources\Students\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('madrasa_class_id')
                    ->relationship('madrasaClass', 'name'),
                Select::make('member_id')
                    ->relationship('member', 'id'),
                TextInput::make('first_name')
                    ->required(),
                TextInput::make('last_name'),
                TextInput::make('gender'),
                DatePicker::make('date_of_birth'),
                TextInput::make('guardian_name'),
                TextInput::make('guardian_phone')
                    ->tel(),
                DatePicker::make('enrolled_at'),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
