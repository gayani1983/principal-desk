<?php

namespace App\Filament\Admin\Clusters\StudentWelfare\Resources;

use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentTransferHistoryResource\Pages;
use App\Filament\Admin\Clusters\StudentWelfare\StudentWelfare as StudentWelfareCluster;
use App\Models\MasterStudent;
use App\Models\Student\StudentTransferHistory;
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

class StudentTransferHistoryResource extends Resource
{
    protected static ?string $model = StudentTransferHistory::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-arrow-path';

    public static function getCluster(): ?string
    {
        return StudentWelfareCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Student Transfer History';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Transfer Details')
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
                    Forms\Components\TextInput::make('previous_school_name')
                        ->label('Previous School')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Forms\Components\DatePicker::make('date_left')
                        ->label('Date Left')
                        ->native(false)
                        ->nullable(),
                    Forms\Components\RichEditor::make('reason_for_leaving')
                        ->label('Reason for Leaving')
                        ->columnSpanFull()
                        ->nullable(),
                    Forms\Components\TextInput::make('records_url')
                        ->label('Supporting Records')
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
                    ->formatStateUsing(static function ($state, StudentTransferHistory $record): string {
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
                Tables\Columns\TextColumn::make('previous_school_name')
                    ->label('Previous School')
                    ->searchable()
                    ->formatStateUsing(static fn (?string $state): ?string => $state ? Str::of($state)->limit(60) : null)
                    ->tooltip(static fn (?string $state): ?string => $state),
                Tables\Columns\TextColumn::make('date_left')
                    ->label('Date Left')
                    ->date()
                    ->sortable(),
            ])
            ->defaultSort('date_left', 'desc')
            ->recordActions([
                Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('student')
                            ->label('Student')
                            ->state(static function (StudentTransferHistory $record): string {
                                $student = $record->student;

                                if (! $student) {
                                    return 'Student #'.$record->student_id;
                                }

                                $name = trim(($student->first_name_en ?? '').' '.($student->last_name_en ?? ''));

                                return $student->admission_no
                                    ? ($name !== '' ? $name.' ['.$student->admission_no.']' : $student->admission_no)
                                    : ($name !== '' ? $name : 'Student #'.$student->getKey());
                            }),
                        InfolistComponents\TextEntry::make('previous_school_name')
                            ->label('Previous School'),
                        InfolistComponents\TextEntry::make('date_left')
                            ->label('Date Left')
                            ->date(),
                        InfolistComponents\TextEntry::make('reason_for_leaving')
                            ->label('Reason for Leaving')
                            ->html()
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('records_url')
                            ->label('Supporting Records')
                            ->url(fn (?string $state): ?string => $state)
                            ->openUrlInNewTab(),
                    ]),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (StudentTransferHistory $record): void {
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
                                if ($record instanceof StudentTransferHistory) {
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
            'index' => Pages\ListStudentTransferHistory::route('/'),
            'create' => Pages\CreateStudentTransferHistory::route('/create'),
            'edit' => Pages\EditStudentTransferHistory::route('/{record}/edit'),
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
