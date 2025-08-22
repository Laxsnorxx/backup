<?php

namespace App\Filament\Resources\Fares\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;

class FaresTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('no')
                    ->label('No.')
                    ->rowIndex(),
                TextColumn::make('route_id')
                    ->label('Route')
                    ->getStateUsing(function ($record) {
                        return $record->route ? $record->route->origin . ' -> ' . $record->route->destination : '-';
                    }),
                TextColumn::make('passengerType.name')
                    ->searchable()
                    ->label('Types')
                    ->sortable(),
                 TextColumn::make('fare')
                ->searchable()
                ->label('Fare')
                ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
