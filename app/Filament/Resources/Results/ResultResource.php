<?php

namespace App\Filament\Resources\Results;

use App\Filament\Resources\Results\Pages\CreateResult;
use App\Filament\Resources\Results\Pages\EditResult;
use App\Filament\Resources\Results\Pages\ListResults;
use App\Models\Result;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ResultResource extends Resource
{
    protected static ?string $model = Result::class;
    protected static ?string $navigationLabel = 'Results';
    protected static ?int $navigationSort = 8;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('exam_id')
                ->label('Exam')
                ->relationship('exam', 'name')
                ->required(),
            Select::make('student_id')
                ->label('Student')
                ->relationship('student', 'name')
                ->searchable()
                ->required(),
            TextInput::make('marks_obtained')->numeric()->required(),
            TextInput::make('grade')->maxLength(5)->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.name')->label('Student')->searchable()->sortable(),
                TextColumn::make('exam.name')->label('Exam')->sortable(),
                TextColumn::make('marks_obtained')->sortable(),
                TextColumn::make('grade')->badge()->color('success'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListResults::route('/'),
            'create' => CreateResult::route('/create'),
            'edit' => EditResult::route('/{record}/edit'),
        ];
    }
}
