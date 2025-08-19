<?php

namespace App\Filament\Resources\Routes\Tables;

use App\Models\Route;
use App\Filament\Resources\RouteResource;
use Filament\Forms;
use Filament\Tables\Table;
use Filament\Tables;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class RoutesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('No.')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('origin')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('destination')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('M d, Y')
                    ->sortable(),
            ])

            ->filters([
                Tables\Filters\SelectFilter::make('origin')
                    ->label('Origin')
                    ->options(fn () => \App\Models\Route::pluck('origin', 'origin')->unique()),

                Tables\Filters\SelectFilter::make('destination')
                    ->label('Destination')
                    ->options(fn () => \App\Models\Route::pluck('destination', 'destination')->unique()),
            ])

            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])

            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])

            ->paginated([10, 25, 50, 100]);
    }
}
