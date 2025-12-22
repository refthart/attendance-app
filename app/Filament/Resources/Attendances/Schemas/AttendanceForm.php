<?php

namespace App\Filament\Resources\Attendances\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use HusamTariq\FilamentTimePicker\Forms\Components\TimePickerField;
use Dotswan\MapPicker\Fields\Map;

class AttendanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->schema([
                // Hidden user_id field
                Hidden::make('user_id')
                    ->default(fn() => auth()->id()),

                // Show current user's name (not editable)
                Placeholder::make('user_name')
                    ->label('User')
                    ->content(fn() => auth()->user()?->name ?? 'N/A'),

                // Select a schedule from schedules table
                Select::make('schedule_id')
                    ->relationship('schedule', 'name')
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(fn ($state, callable $set) => $set('is_late', false)),

                // Date of attendance
                DatePicker::make('attendance_date')
                    ->required(),

                // Check-in and check-out times with plugin
                TimePickerField::make('check_in_time')
                    ->reactive(),
                    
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
                    ->clickable(true)
                    ->tilesUrl("https://tile.openstreetmap.de/{z}/{x}/{y}.png")
                    ->zoom(15)
                    ->detectRetina()
                    ->showMyLocationButton()
                    ->dehydrated(false),

                // Notes
                Textarea::make('notes')
                    ->columnSpanFull(),
            ]);
    }
}