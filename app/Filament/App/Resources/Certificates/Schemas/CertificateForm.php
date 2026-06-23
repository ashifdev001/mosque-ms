<?php

namespace App\Filament\App\Resources\Certificates\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CertificateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('member_id')
                    ->relationship('member', 'id'),
                TextInput::make('type')
                    ->required()
                    ->default('membership'),
                TextInput::make('recipient_name')
                    ->required(),
                DatePicker::make('issued_on')
                    ->required(),
                TextInput::make('reference_no'),
                Textarea::make('details')
                    ->columnSpanFull(),
            ]);
    }
}
