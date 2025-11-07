<?php

namespace App\Filament\Admin\Clusters\StudentWelfare\Resources;

use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentHealthCheckResource\Pages;
use App\Filament\Admin\Clusters\StudentWelfare\StudentWelfare as StudentWelfareCluster;
use App\Models\MasterStudent;
use App\Models\Student\StudentHealthCheck;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class StudentHealthCheckResource extends Resource
{
    protected static ?string $model = StudentHealthCheck::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-chart-bar';

    public static function getCluster(): ?string
    {
        return StudentWelfareCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Student Health Checks';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Health Check Details')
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
                    Forms\Components\DatePicker::make('check_date')
                        ->label('Check Date')
                        ->native(false)
                        ->required(),
                    Forms\Components\TextInput::make('height_cm')
                        ->label('Height (cm)')
                        ->numeric()
                        ->step('0.01')
                        ->nullable(),
                    Forms\Components\TextInput::make('weight_kg')
                        ->label('Weight (kg)')
                        ->numeric()
                        ->step('0.01')
                        ->nullable(),
                    Forms\Components\RichEditor::make('notes')
                        ->label('Notes')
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
                    ->formatStateUsing(static function ($state, StudentHealthCheck $record): string {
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
                Tables\Columns\TextColumn::make('check_date')
                    ->label('Check Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('height_cm')
                    ->label('Height (cm)')
                    ->formatStateUsing(static fn (?string $state): ?string => $state !== null ? number_format((float) $state, 2).' cm' : null)
                    ->alignRight(),
                Tables\Columns\TextColumn::make('weight_kg')
                    ->label('Weight (kg)')
                    ->formatStateUsing(static fn (?string $state): ?string => $state !== null ? number_format((float) $state, 2).' kg' : null)
                    ->alignRight(),
            ])
            ->defaultSort('check_date', 'desc')
            ->recordActions([
                Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('student')
                            ->label('Student')
                            ->state(static function (StudentHealthCheck $record): string {
                                $student = $record->student;

                                if (! $student) {
                                    return 'Student #'.$record->student_id;
                                }

                                $name = trim(($student->first_name_en ?? '').' '.($student->last_name_en ?? ''));

                                return $student->admission_no
                                    ? ($name !== '' ? $name.' ['.$student->admission_no.']' : $student->admission_no)
                                    : ($name !== '' ? $name : 'Student #'.$student->getKey());
                            }),
                        InfolistComponents\TextEntry::make('check_date')
                            ->label('Check Date')
                            ->date(),
                        InfolistComponents\TextEntry::make('height_cm')
                            ->label('Height (cm)')
                            ->state(static fn (?string $state): ?string => $state !== null ? number_format((float) $state, 2).' cm' : null),
                        InfolistComponents\TextEntry::make('weight_kg')
                            ->label('Weight (kg)')
                            ->state(static fn (?string $state): ?string => $state !== null ? number_format((float) $state, 2).' kg' : null),
                        InfolistComponents\TextEntry::make('notes')
                            ->label('Notes')
                            ->html()
                            ->columnSpanFull(),
                    ]),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (StudentHealthCheck $record): void {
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
                                if ($record instanceof StudentHealthCheck) {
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
            'index' => Pages\ListStudentHealthChecks::route('/'),
            'create' => Pages\CreateStudentHealthCheck::route('/create'),
            'edit' => Pages\EditStudentHealthCheck::route('/{record}/edit'),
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
