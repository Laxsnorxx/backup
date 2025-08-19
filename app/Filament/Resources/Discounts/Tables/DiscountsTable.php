<?php

namespace App\Filament\Resources\Discounts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables;

class DiscountsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
              Tables\Columns\TextColumn::make('type')
                ->searchable()
                ->sortable(),
              Tables\Columns\TextColumn::make('percent')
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
