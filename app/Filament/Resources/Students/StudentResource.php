<?php

namespace App\Filament\Resources\Students;

use App\Filament\Resources\Students\Pages\CreateStudent;
use App\Filament\Resources\Students\Pages\EditStudent;
use App\Filament\Resources\Students\Pages\ListStudents;
use App\Models\Student;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;
    protected static ?string $navigationLabel = 'Students';
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->required()
                ->maxLength(255),
            TextInput::make('roll_number')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(50),
            Select::make('gender')
                ->options(['male' => 'Male', 'female' => 'Female'])
                ->required(),
            DatePicker::make('date_of_birth')
                ->required(),
            Select::make('class_room_id')
                ->label('Class')
                ->relationship('classRoom', 'name')
                ->required(),
            TextInput::make('guardian_name')
                ->required()
                ->maxLength(255),
            TextInput::make('guardian_phone')
                ->tel()
                ->required(),
            TextInput::make('phone')
                ->tel()
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('roll_number')->sortable(),
                TextColumn::make('classRoom.name')->label('Class')->sortable(),
                TextColumn::make('gender')->badge()
                    ->color(fn($state) => $state === 'male' ? 'info' : 'success'),
                TextColumn::make('guardian_name')->searchable(),
                TextColumn::make('phone'),
            ])
            ->filters([
                SelectFilter::make('class_room_id')
                    ->label('Filter by Class')
                    ->relationship('classRoom', 'name'),
                SelectFilter::make('gender')
                    ->options(['male' => 'Male', 'female' => 'Female']),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStudents::route('/'),
            'create' => CreateStudent::route('/create'),
            'edit' => EditStudent::route('/{record}/edit'),
        ];
    }
}
