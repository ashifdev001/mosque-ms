<?php

namespace App\Filament\App\Resources\Nikahs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class NikahsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('groom_name')
                    ->searchable(),
                TextColumn::make('bride_name')
                    ->searchable(),
                TextColumn::make('nikah_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('wali_name')
                    ->searchable(),
                TextColumn::make('mahr_amount')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('witness1')
                    ->searchable(),
                TextColumn::make('witness2')
                    ->searchable(),
                TextColumn::make('officiant')
                    ->searchable(),
                TextColumn::make('certificate_no')
                    ->searchable(),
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
