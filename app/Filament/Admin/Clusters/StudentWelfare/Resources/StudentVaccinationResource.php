<?php

namespace App\Filament\Admin\Clusters\StudentWelfare\Resources;

use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentVaccinationResource\Pages;
use App\Filament\Admin\Clusters\StudentWelfare\StudentWelfare as StudentWelfareCluster;
use App\Models\MasterStudent;
use App\Models\Student\StudentVaccination;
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

class StudentVaccinationResource extends Resource
{
    protected static ?string $model = StudentVaccination::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-shield-check';

    public static function getCluster(): ?string
    {
        return StudentWelfareCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Student Vaccinations';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Vaccination Details')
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
                    Forms\Components\TextInput::make('name')
                        ->label('Vaccine Name')
                        ->required()
                        ->maxLength(191),
                    Forms\Components\DatePicker::make('date_taken')
                        ->label('Date Taken')
                        ->native(false)
                        ->required(),
                    Forms\Components\TextInput::make('where_taken')
                        ->label('Where Taken')
                        ->maxLength(191)
                        ->nullable(),
                    Forms\Components\TextInput::make('record_url')
                        ->label('Record Link')
                        ->maxLength(2048)
                        ->url()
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
                    ->formatStateUsing(static function ($state, StudentVaccination $record): string {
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
                Tables\Columns\TextColumn::make('name')
                    ->label('Vaccine')
                    ->searchable()
                    ->formatStateUsing(static fn (?string $state): ?string => $state ? Str::of($state)->limit(50) : null)
                    ->tooltip(static fn (?string $state): ?string => $state),
                Tables\Columns\TextColumn::make('date_taken')
                    ->label('Date Taken')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('where_taken')
                    ->label('Location')
                    ->toggleable()
                    ->searchable(),
            ])
            ->defaultSort('date_taken', 'desc')
            ->recordActions([
                Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('student')
                            ->label('Student')
                            ->state(static function (StudentVaccination $record): string {
                                $student = $record->student;

                                if (! $student) {
                                    return 'Student #'.$record->student_id;
                                }

                                $name = trim(($student->first_name_en ?? '').' '.($student->last_name_en ?? ''));

                                return $student->admission_no
                                    ? ($name !== '' ? $name.' ['.$student->admission_no.']' : $student->admission_no)
                                    : ($name !== '' ? $name : 'Student #'.$student->getKey());
                            }),
                        InfolistComponents\TextEntry::make('name')
                            ->label('Vaccine'),
                        InfolistComponents\TextEntry::make('date_taken')
                            ->label('Date Taken')
                            ->date(),
                        InfolistComponents\TextEntry::make('where_taken')
                            ->label('Where Taken'),
                        InfolistComponents\TextEntry::make('record_url')
                            ->label('Record Link')
                            ->url(fn (?string $state): ?string => $state)
                            ->openUrlInNewTab(),
                    ]),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (StudentVaccination $record): void {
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
                                if ($record instanceof StudentVaccination) {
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
            'index' => Pages\ListStudentVaccinations::route('/'),
            'create' => Pages\CreateStudentVaccination::route('/create'),
            'edit' => Pages\EditStudentVaccination::route('/{record}/edit'),
        ];
    }

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }

    public static function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
