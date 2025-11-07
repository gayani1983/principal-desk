<?php

namespace App\Filament\Admin\Clusters\Curriculum\Resources;

use App\Filament\Admin\Clusters\Curriculum\Curriculum;
use App\Models\Curriculum\CurriculumActivityPlan;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CurriculumActivityPlanResource extends Resource
{
    protected static ?string $model = CurriculumActivityPlan::class;

    protected static ?string $cluster = Curriculum::class;

    protected static ?string $navigationLabel = 'Activity Plans';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-queue-list';

    protected static ?int $navigationSort = 20;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Activity Plan Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('teacher_id')
                            ->label('Teacher')
                            ->relationship('teacher', 'emp_no')
                            ->getOptionLabelFromRecordUsing(static fn ($record): string => trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? '')) ?: ($record->emp_no ?? 'Staff Member'))
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('class_allocation_id')
                            ->label('Class')
                            ->relationship('classAllocation', 'class_name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('subject_id')
                            ->label('Subject')
                            ->relationship('subject', 'name_en')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('academic_year_id')
                            ->label('Academic Year')
                            ->relationship('academicYear', 'year_code')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('term')
                            ->label('Term')
                            ->options([
                                'term_1' => 'Term 1',
                                'term_2' => 'Term 2',
                                'term_3' => 'Term 3',
                            ])
                            ->native(false)
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                            ])
                            ->native(false)
                            ->required(),
                        Forms\Components\Textarea::make('competency')
                            ->label('Competency')
                            ->required()
                            ->columnSpanFull()
                            ->rows(4),
                        Forms\Components\TextInput::make('competency_level')
                            ->label('Competency Level')
                            ->maxLength(191)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('learning_outcome')
                            ->label('Learning Outcome')
                            ->required()
                            ->columnSpanFull()
                            ->rows(4),
                        Forms\Components\TextInput::make('marks')
                            ->label('Marks')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->step(0.01)
                            ->nullable(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('teacher')
                    ->label('Teacher')
                    ->formatStateUsing(static function (CurriculumActivityPlan $record): ?string {
                        if (! $record->teacher) {
                            return null;
                        }

                        $fullName = trim(($record->teacher->first_name_en ?? '').' '.($record->teacher->last_name_en ?? ''));

                        if ($fullName !== '') {
                            return $fullName;
                        }

                        return $record->teacher->emp_no ?? null;
                    })
                    ->searchable(query: static fn ($query, string $search) => $query
                        ->whereHas('teacher', static function ($teacherQuery) use ($search): void {
                            $teacherQuery->where('first_name_en', 'like', "%{$search}%")
                                ->orWhere('last_name_en', 'like', "%{$search}%")
                                ->orWhere('emp_no', 'like', "%{$search}%");
                        })),
                TextColumn::make('classAllocation.class_name')
                    ->label('Class')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('subject.name_en')
                    ->label('Subject')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('academicYear.year_code')
                    ->label('Year')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('term')
                    ->label('Term')
                    ->badge()
                    ->color(static fn (?string $state): string => match ($state) {
                        'term_1' => 'gray',
                        'term_2' => 'warning',
                        'term_3' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(static fn (?string $state): string => match ($state) {
                        'term_1' => 'Term 1',
                        'term_2' => 'Term 2',
                        'term_3' => 'Term 3',
                        null => 'N/A',
                        '' => 'N/A',
                        default => ucfirst($state),
                    }),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(static fn (?string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('marks')
                    ->label('Marks')
                    ->alignRight()
                    ->formatStateUsing(static fn ($state): string => $state === null ? '-' : number_format((float) $state, 2))
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                SelectFilter::make('academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'year_code')
                    ->preload(),
                SelectFilter::make('term')
                    ->label('Term')
                    ->options([
                        'term_1' => 'Term 1',
                        'term_2' => 'Term 2',
                        'term_3' => 'Term 3',
                    ]),
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                    ]),
            ])
            ->recordActions([
                Actions\ViewAction::make(),
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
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
            'index' => CurriculumActivityPlanResource\Pages\ListCurriculumActivityPlans::route('/'),
            'create' => CurriculumActivityPlanResource\Pages\CreateCurriculumActivityPlan::route('/create'),
            'view' => CurriculumActivityPlanResource\Pages\ViewCurriculumActivityPlan::route('/{record}'),
            'edit' => CurriculumActivityPlanResource\Pages\EditCurriculumActivityPlan::route('/{record}/edit'),
        ];
    }
}
