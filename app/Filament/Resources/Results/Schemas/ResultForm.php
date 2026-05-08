<?php

namespace App\Filament\Resources\Results\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ResultForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('exam_id')
                    ->required()
                    ->numeric(),
                TextInput::make('student_id')
                    ->required()
                    ->numeric(),
                TextInput::make('marks_obtained')
                    ->required()
                    ->numeric(),
                TextInput::make('grade'),
            ]);
    }
}
