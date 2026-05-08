<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('roll_number')
                    ->required(),
                TextInput::make('gender')
                    ->required(),
                DatePicker::make('date_of_birth')
                    ->required(),
                TextInput::make('phone')
                    ->tel(),
                TextInput::make('guardian_name')
                    ->required(),
                TextInput::make('guardian_phone')
                    ->tel()
                    ->required(),
                TextInput::make('class_room_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
