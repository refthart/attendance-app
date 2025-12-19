<?php

namespace App\Filament\Resources\Attendances\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AttendancesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name') // shows the user's name
                    ->label('User')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('schedule.name') // shows the schedule name
                    ->label('Schedule')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('attendance_date') // attendance date
                    ->date()
                    ->sortable(),

                TextColumn::make('check_in_time') // check-in time
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('check_out_time') // check-out time
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('latitude') // latitude
                    ->numeric()
                    ->sortable(),

                TextColumn::make('longitude') // longitude
                    ->numeric()
                    ->sortable(),

                IconColumn::make('is_late') // late status
                    ->boolean(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}