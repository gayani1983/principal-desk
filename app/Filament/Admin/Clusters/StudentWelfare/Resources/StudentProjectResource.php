<?php

namespace App\Filament\Admin\Clusters\StudentWelfare\Resources;

use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentProjectResource\Pages;
use App\Filament\Admin\Clusters\StudentWelfare\StudentWelfare as StudentWelfareCluster;
use App\Models\MasterStudent;
use App\Models\Student\StudentProject;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StudentProjectResource extends Resource
{
    protected static ?string $model = StudentProject::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-beaker';

    public static function getCluster(): ?string
    {
        return StudentWelfareCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Student Projects';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Project Details')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('student_id')
                        ->label('Student')
                        ->relationship('student', 'first_name_en')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->getOptionLabelFromRecordUsing(static function (MasterStudent $record): string {
                            $name = trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? ''));

                            return $record->admission_no
                                ? ($name !== '' ? $name.' ['.$record->admission_no.']' : $record->admission_no)
                                : ($name !== '' ? $name : 'Student #'.$record->getKey());
                        }),
                    Forms\Components\TextInput::make('project_name')
                        ->label('Project Name')
                        ->required()
                        ->maxLength(191),
                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->native(false)
                        ->required()
                        ->options([
                            'In Progress' => 'In Progress',
                            'Completed' => 'Completed',
                            'On Hold' => 'On Hold',
                        ])
                        ->default('In Progress'),
                    Forms\Components\DatePicker::make('date_completed')
                        ->label('Date Completed')
                        ->native(false)
                        ->nullable(),
                    Forms\Components\TextInput::make('team_members')
                        ->label('Team Members')
                        ->maxLength(255)
                        ->nullable(),
                    Forms\Components\TextInput::make('project_url')
                        ->label('Project Link (GitHub, etc.)')
                        ->maxLength(2048)
                        ->url()
                        ->nullable(),
                    Forms\Components\RichEditor::make('description')
                        ->label('Description')
                        ->columnSpanFull()
                        ->nullable(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('student.first_name_en')
                    ->label('Student')
                    ->formatStateUsing(static function ($state, StudentProject $record): string {
                        $student = $record->student;

                        if (! $student) {
                            return 'Student #'.$record->student_id;
                        }

                        $name = trim(($student->first_name_en ?? '').' '.($student->last_name_en ?? ''));

                        return $student->admission_no
                            ? ($name !== '' ? $name.' ['.$student->admission_no.']' : $student->admission_no)
                            : ($name !== '' ? $name : 'Student #'.$student->getKey());
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('project_name')
                    ->label('Project Name')
                    ->searchable()
                    ->formatStateUsing(static fn (?string $state): ?string => $state ? Str::of($state)->limit(60) : null)
                    ->tooltip(static fn (?string $state): ?string => $state),
                Tables\Columns\TextColumn::make('date_completed')
                    ->label('Date Completed')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'primary' => ['In Progress'],
                        'success' => ['Completed'],
                        'warning' => ['On Hold'],
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('student')
                            ->label('Student')
                            ->state(static function (StudentProject $record): string {
                                $student = $record->student;

                                if (! $student) {
                                    return 'Student #'.$record->student_id;
                                }

                                $name = trim(($student->first_name_en ?? '').' '.($student->last_name_en ?? ''));

                                return $student->admission_no
                                    ? ($name !== '' ? $name.' ['.$student->admission_no.']' : $student->admission_no)
                                    : ($name !== '' ? $name : 'Student #'.$student->getKey());
                            }),
                        InfolistComponents\TextEntry::make('project_name')
                            ->label('Project Name'),
                        InfolistComponents\TextEntry::make('status')
                            ->label('Status')
                            ->badge(),
                        InfolistComponents\TextEntry::make('date_completed')
                            ->label('Date Completed')
                            ->date(),
                        InfolistComponents\TextEntry::make('team_members')
                            ->label('Team Members'),
                        InfolistComponents\TextEntry::make('project_url')
                            ->label('Project Link')
                            ->url(fn (?string $state): ?string => $state)
                            ->openUrlInNewTab(),
                        InfolistComponents\TextEntry::make('description')
                            ->label('Description')
                            ->html()
                            ->columnSpanFull(),
                    ]),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (StudentProject $record): void {
                        $record->deleted_by = Auth::id();
                        $record->saveQuietly();
                    })
                    ->color('danger'),
            ])
            ->toolbarActions([
                Actions\CreateAction::make(),
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->before(static function ($records): void {
                            foreach ($records as $record) {
                                if ($record instanceof StudentProject) {
                                    $record->deleted_by = Auth::id();
                                    $record->saveQuietly();
                                }
                            }
                        }),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudentProjects::route('/'),
            'create' => Pages\CreateStudentProject::route('/create'),
            'edit' => Pages\EditStudentProject::route('/{record}/edit'),
        ];
    }
}
