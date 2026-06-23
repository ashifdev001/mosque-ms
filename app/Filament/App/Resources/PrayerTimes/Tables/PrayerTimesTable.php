<?php

namespace App\Filament\App\Resources\PrayerTimes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PrayerTimesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date')
                    ->date()
                    ->sortable(),
                TextColumn::make('fajr')
                    ->time()
                    ->sortable(),
                TextColumn::make('dhuhr')
                    ->time()
                    ->sortable(),
                TextColumn::make('asr')
                    ->time()
                    ->sortable(),
                TextColumn::make('maghrib')
                    ->time()
                    ->sortable(),
                TextColumn::make('isha')
                    ->time()
                    ->sortable(),
                TextColumn::make('jumuah')
                    ->time()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
