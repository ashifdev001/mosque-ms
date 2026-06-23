<?php

namespace App\Filament\App\Resources\MadrasaFees\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MadrasaFeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')
                    ->relationship('student', 'id')
                    ->required(),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                TextInput::make('period'),
                DatePicker::make('due_on'),
                DatePicker::make('paid_on'),
                TextInput::make('status')
                    ->required()
                    ->default('pending'),
            ]);
    }
}
