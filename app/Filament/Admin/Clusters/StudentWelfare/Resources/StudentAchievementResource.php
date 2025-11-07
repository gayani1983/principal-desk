<?php

namespace App\Filament\Admin\Clusters\StudentWelfare\Resources;

use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentAchievementResource\Pages;
use App\Filament\Admin\Clusters\StudentWelfare\StudentWelfare as StudentWelfareCluster;
use App\Models\MasterStudent;
use App\Models\Student\StudentAchievement;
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

class StudentAchievementResource extends Resource
{
    protected static ?string $model = StudentAchievement::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-trophy';

    public static function getCluster(): ?string
    {
        return StudentWelfareCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Student Achievements';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Achievement Details')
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
                    Forms\Components\DatePicker::make('date_achieved')
                        ->label('Date Achieved')
                        ->native(false)
                        ->required(),
                    Forms\Components\Select::make('type')
                        ->label('Type')
                        ->native(false)
                        ->required()
                        ->options([
                            'Academic' => 'Academic',
                            'Sports' => 'Sports',
                            'Arts' => 'Arts',
                            'Leadership' => 'Leadership',
                            'Community Service' => 'Community Service',
                            'Other' => 'Other',
                        ]),
                    Forms\Components\TextInput::make('title')
                        ->label('Title')
                        ->required()
                        ->maxLength(191)
                        ->columnSpanFull(),
                    Forms\Components\RichEditor::make('description')
                        ->label('Description')
                        ->columnSpanFull()
                        ->nullable(),
                    Forms\Components\FileUpload::make('certificate_url')
                        ->label('Scanned Certificate/Award')
                        ->disk('public')
                        ->directory('certificates')
                        ->visibility('public')
                        ->preserveFilenames()
                        ->openable()
                        ->downloadable()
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
                    ->formatStateUsing(static function ($state, StudentAchievement $record): string {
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
                Tables\Columns\TextColumn::make('date_achieved')
                    ->label('Date Achieved')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->colors([
                        'primary' => ['Academic', 'Leadership'],
                        'success' => ['Sports', 'Arts'],
                        'warning' => ['Community Service'],
                        'gray' => ['Other'],
                    ]),
                Tables\Columns\TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->formatStateUsing(static fn (?string $state): ?string => $state ? Str::of($state)->limit(60) : null)
                    ->tooltip(static fn (?string $state): ?string => $state),
            ])
            ->defaultSort('date_achieved', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'Academic' => 'Academic',
                        'Sports' => 'Sports',
                        'Arts' => 'Arts',
                        'Leadership' => 'Leadership',
                        'Community Service' => 'Community Service',
                        'Other' => 'Other',
                    ]),
            ])
            ->recordActions([
                Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('student')
                            ->label('Student')
                            ->state(static function (StudentAchievement $record): string {
                                $student = $record->student;

                                if (! $student) {
                                    return 'Student #'.$record->student_id;
                                }

                                $name = trim(($student->first_name_en ?? '').' '.($student->last_name_en ?? ''));

                                return $student->admission_no
                                    ? ($name !== '' ? $name.' ['.$student->admission_no.']' : $student->admission_no)
                                    : ($name !== '' ? $name : 'Student #'.$student->getKey());
                            }),
                        InfolistComponents\TextEntry::make('date_achieved')
                            ->label('Date Achieved')
                            ->date(),
                        InfolistComponents\TextEntry::make('type')
                            ->label('Type')
                            ->badge(),
                        InfolistComponents\TextEntry::make('title')
                            ->label('Title'),
                        InfolistComponents\TextEntry::make('description')
                            ->label('Description')
                            ->html()
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('certificate_url')
                            ->label('Scanned Certificate/Award')
                            ->url(fn (?string $state): ?string => $state)
                            ->openUrlInNewTab(),
                    ]),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (StudentAchievement $record): void {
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
                                if ($record instanceof StudentAchievement) {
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
            'index' => Pages\ListStudentAchievements::route('/'),
            'create' => Pages\CreateStudentAchievement::route('/create'),
            'edit' => Pages\EditStudentAchievement::route('/{record}/edit'),
        ];
    }
}
