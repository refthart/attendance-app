<?php

namespace App\Filament\Resources\Attendances\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Filament\Exports\AttendanceExporter;

class AttendancesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('User')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('schedule.name')
                    ->label('Schedule')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('attendance_date')
                    ->date()
                    ->sortable(),

                TextColumn::make('check_in_time')
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('check_out_time')
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('latitude')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('longitude')
                    ->numeric()
                    ->sortable(),

                IconColumn::make('is_late')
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