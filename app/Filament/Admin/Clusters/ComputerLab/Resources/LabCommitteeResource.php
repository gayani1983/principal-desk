<?php

namespace App\Filament\Admin\Clusters\ComputerLab\Resources;

use App\Filament\Admin\Clusters\ComputerLab\ComputerLab;
use App\Filament\Admin\Clusters\ComputerLab\Resources\LabCommitteeResource\Pages;
use App\Models\Lab\LabCommittee;
use App\Models\MasterAcademicYear;
use App\Models\MasterStudent;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Arr;

class LabCommitteeResource extends Resource
{
    protected static ?string $model = LabCommittee::class;

    protected static ?string $modelLabel = 'Lab Committee Member';

    protected static ?string $pluralModelLabel = 'Lab Committee';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-users';

    protected static ?string $cluster = ComputerLab::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Committee Assignment')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('student_id')
                            ->label('Student')
                            ->relationship('student', 'first_name_en')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->getOptionLabelFromRecordUsing(fn (MasterStudent $record): string => static::formatStudentLabel($record)),
                        Forms\Components\Select::make('academic_year_id')
                            ->label('Academic Year')
                            ->relationship('academicYear', 'name_en')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->getOptionLabelFromRecordUsing(fn (MasterAcademicYear $record): string => $record->name_en ?? $record->year_code ?? 'Academic Year'),
                        Forms\Components\TextInput::make('role_en')
                            ->label('Role (EN)')
                            ->required()
                            ->maxLength(191),
                        Forms\Components\TextInput::make('role_ta_uni')
                            ->label('Role (TA Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('role_si_uni')
                            ->label('Role (SI Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('role_ta_ttf')
                            ->label('Role (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('role_si_ttf')
                            ->label('Role (SI TTF)')
                            ->maxLength(191),
                    ]),
                Components\Section::make('Notes')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('notes_en')
                            ->label('Notes (EN)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_ta_uni')
                            ->label('Notes (TA Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_si_uni')
                            ->label('Notes (SI Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_ta_ttf')
                            ->label('Notes (TA TTF)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_si_ttf')
                            ->label('Notes (SI TTF)')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('academicYear.name_en')
                    ->label('Academic Year')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('student')
                    ->label('Student')
                    ->getStateUsing(fn (LabCommittee $record): ?string => $record->student ? static::formatStudentLabel($record->student) : null)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('role_en')
                    ->label('Role')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('academic_year_id', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'name_en'),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete committee member')
                    ->modalDescription('This will remove the student from the lab committee for the selected academic year.')
                    ->color('danger'),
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
            'index' => Pages\ListLabCommittee::route('/'),
            'create' => Pages\CreateLabCommittee::route('/create'),
            'edit' => Pages\EditLabCommittee::route('/{record}/edit'),
        ];
    }

    protected static function formatStudentLabel(MasterStudent $student): string
    {
        return trim(Arr::join([
            $student->admission_no,
            $student->first_name_en,
            $student->last_name_en,
        ], ' '));
    }
}
