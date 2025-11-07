<?php

namespace App\Filament\Admin\Clusters\Administration\Resources;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminClubAssignmentStudentResource\Pages;
use App\Models\Admin\AdminClubAssignmentStudent;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class AdminClubAssignmentStudentResource extends Resource
{
    protected static ?string $model = AdminClubAssignmentStudent::class;

    protected static ?string $cluster = Administration::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Club Students';

    protected static ?int $navigationSort = 10;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Assignment Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('student_id')
                            ->label('Student')
                            ->relationship('student', 'first_name_en')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(
                                static fn ($record): string => trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? '')) ?: ($record->admission_no ?? 'Student')
                            )
                            ->unique(
                                ignoreRecord: true,
                                modifyRuleUsing: static fn (Unique $rule, callable $get) => $rule
                                    ->where('club_id', $get('club_id'))
                                    ->where('academic_year_id', $get('academic_year_id'))
                                    ->where('role', $get('role'))
                            ),
                        Forms\Components\Select::make('club_id')
                            ->label('Club')
                            ->relationship('club', 'name_en')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('academic_year_id')
                            ->label('Academic Year')
                            ->relationship('academicYear', 'name_en')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('role')
                            ->label('Role')
                            ->options([
                                'president' => 'President',
                                'vice_president' => 'Vice President',
                                'secretary' => 'Secretary',
                                'treasurer' => 'Treasurer',
                                'member' => 'Member',
                            ])
                            ->required()
                            ->native(false),
                        Forms\Components\DatePicker::make('from_date')
                            ->label('From Date')
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->closeOnDateSelection()
                            ->nullable(),
                        Forms\Components\DatePicker::make('to_date')
                            ->label('To Date')
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->closeOnDateSelection()
                            ->nullable()
                            ->rule('after_or_equal:from_date'),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'active' => 'Active',
                                'completed' => 'Completed',
                            ])
                            ->default('active')
                            ->native(false),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('student')
                    ->label('Student')
                    ->formatStateUsing(
                        static fn (AdminClubAssignmentStudent $record): ?string => $record->student
                            ? trim(($record->student->first_name_en ?? '').' '.($record->student->last_name_en ?? ''))
                            : null
                    )
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('club.name_en')
                    ->label('Club')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('role')
                    ->label('Role')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'active' ? 'success' : 'gray')
                    ->sortable(),
                Tables\Columns\TextColumn::make('from_date')
                    ->label('From')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('to_date')
                    ->label('To')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('academicYear.name_en')
                    ->label('Academic Year')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'name_en')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('club_id')
                    ->label('Club')
                    ->relationship('club', 'name_en')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Active',
                        'completed' => 'Completed',
                    ]),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete club student assignment')
                    ->modalDescription('This will remove the student from the club for the selected year.')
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
            'index' => Pages\ListAdminClubAssignmentsStudents::route('/'),
            'create' => Pages\CreateAdminClubAssignmentStudent::route('/create'),
            'view' => Pages\ViewAdminClubAssignmentStudent::route('/{record}'),
            'edit' => Pages\EditAdminClubAssignmentStudent::route('/{record}/edit'),
        ];
    }
}
