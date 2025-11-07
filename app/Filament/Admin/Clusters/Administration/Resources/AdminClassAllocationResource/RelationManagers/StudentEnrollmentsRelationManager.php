<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminClassAllocationResource\RelationManagers;

use Filament\Actions;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class StudentEnrollmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'studentEnrollments';

    protected static ?string $recordTitleAttribute = 'student.full_name';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Forms\Components\Select::make('student_id')
                    ->label('Student')
                    ->relationship('student', 'admission_no')
                    ->searchable()
                    ->preload()
                    ->getOptionLabelFromRecordUsing(
                        static fn ($record): string => trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? '')) ?: ($record->admission_no ?? 'Student')
                    )
                    ->required(),
                Forms\Components\DatePicker::make('enrollment_date')
                    ->label('Enrollment Date')
                    ->required()
                    ->default(Carbon::now()),
                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'enrolled' => 'Enrolled',
                        'completed' => 'Completed',
                        'transferred' => 'Transferred',
                    ])
                    ->default('enrolled'),
                Forms\Components\DatePicker::make('exit_date')
                    ->label('Exit Date')
                    ->nullable(),
                Forms\Components\Select::make('exit_reason')
                    ->label('Exit Reason')
                    ->options([
                        'graduated' => 'Graduated',
                        'transferred' => 'Transferred',
                        'withdrawn' => 'Withdrawn',
                        'other' => 'Other',
                    ])
                    ->nullable(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('student')
                    ->label('Student')
                    ->formatStateUsing(
                        static fn ($record): ?string => $record->student
                            ? trim(($record->student->first_name_en ?? '').' '.($record->student->last_name_en ?? ''))
                            : null
                    )
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('academicYear.name_en')
                    ->label('Academic Year')
                    ->badge()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('enrollment_date')
                    ->label('Enrolled On')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'enrolled' => 'success',
                        'completed' => 'gray',
                        default => 'warning',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'enrolled' => 'Enrolled',
                        'completed' => 'Completed',
                        'transferred' => 'Transferred',
                    ]),
            ])
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Remove enrollment')
                    ->modalDescription('This will remove the student from the class allocation.')
                    ->color('danger'),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $owner = $this->getOwnerRecord();
        $userId = Auth::id();

        $data['academic_year_id'] = $owner->academic_year_id;
        $data['created_by'] = $userId;
        $data['updated_by'] = $userId;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $owner = $this->getOwnerRecord();

        $data['academic_year_id'] = $owner->academic_year_id;
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
