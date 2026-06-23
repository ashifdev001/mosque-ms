<?php

namespace App\Filament\App\Resources\Donations\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DonationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('donation_category_id')
                    ->numeric(),
                Select::make('member_id')
                    ->relationship('member', 'id'),
                TextInput::make('donor_name'),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                TextInput::make('currency')
                    ->required()
                    ->default('USD'),
                TextInput::make('method')
                    ->required()
                    ->default('cash'),
                DatePicker::make('donated_at')
                    ->required(),
                TextInput::make('reference'),
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
