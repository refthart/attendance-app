<?php

namespace App\Filament\Resources\Attendances\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use HusamTariq\FilamentTimePicker\Forms\Components\TimePickerField;
use Dotswan\MapPicker\Fields\Map;

class AttendanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                // Automatically set the logged-in user
                Hidden::make('user_id')
                    ->default(fn() => auth()->id()),

                // Select a schedule from schedules table
                Select::make('schedule_id')
                    ->relationship('schedule', 'name')
                    ->required(),

                // Date of attendance
                DatePicker::make('attendance_date')
                    ->required(),

                // Check-in and check-out times with plugin
                TimePickerField::make('check_in_time'),

                TimePickerField::make('check_out_time'),

                // Hidden fields for latitude and longitude
                Hidden::make('latitude')
                    ->default(0),

                Hidden::make('longitude')
                    ->default(0),

                // Map Picker for location
                Map::make('location')
                    ->label('Location')
                    ->columnSpanFull()
                    ->defaultLocation(latitude: -6.9932, longitude: 110.4203)
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        if (is_array($state)) {
                            $set('latitude', $state['lat'] ?? 0);
                            $set('longitude', $state['lng'] ?? 0);
                        }
                    })
                    ->afterStateHydrated(function ($state, callable $set, $record) {
                        if ($record && $record->latitude && $record->longitude) {
                            $set('location', [
                                'lat' => (float) $record->latitude,
                                'lng' => (float) $record->longitude
                            ]);
                        }
                    })
                    ->extraStyles([
                        'min-height: 400px',
                        'border-radius: 8px'
                    ])
                    ->liveLocation(true, true, 5000)
                    ->showMarker()
                    ->markerColor("#22c55eff")
                    ->showFullscreenControl()
                    ->showZoomControl()
                    ->draggable()
                    ->tilesUrl("https://tile.openstreetmap.de/{z}/{x}/{y}.png")
                    ->zoom(15)
                    ->detectRetina()
                    ->showMyLocationButton()
                    ->dehydrated(false),

                // Late toggle
                Toggle::make('is_late')
                    ->required(),

                // Notes
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}
