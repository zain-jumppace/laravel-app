<?php

namespace App\Filament\Resources\Exams;

use App\Filament\Resources\Exams\Pages\CreateExam;
use App\Filament\Resources\Exams\Pages\EditExam;
use App\Filament\Resources\Exams\Pages\ListExams;
use App\Models\Exam;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ExamResource extends Resource
{
    protected static ?string $model = Exam::class;
    protected static ?string $navigationLabel = 'Exams';
    protected static ?int $navigationSort = 7;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required()->maxLength(255),
            DatePicker::make('exam_date')->required(),
            Select::make('class_room_id')
                ->label('Class')
                ->relationship('classRoom', 'name')
                ->required(),
            Select::make('subject_id')
                ->label('Subject')
                ->relationship('subject', 'name')
                ->required(),
            TextInput::make('total_marks')->numeric()->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('classRoom.name')->label('Class'),
                TextColumn::make('subject.name')->label('Subject'),
                TextColumn::make('exam_date')->date()->sortable(),
                TextColumn::make('total_marks')->sortable(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListExams::route('/'),
            'create' => CreateExam::route('/create'),
            'edit' => EditExam::route('/{record}/edit'),
        ];
    }
}
