<?php

namespace App\Filament\Resources\Routes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables;


class RoutesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
              Tables\Columns\TextColumn::make('no.')->sortable(),
              Tables\Columns\TextColumn::make('origin')
                ->searchable()
                ->sortable(),
              Tables\Columns\TextColumn::make('destination')
                ->searchable()
                ->sortable(),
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
