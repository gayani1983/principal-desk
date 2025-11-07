<?php

namespace App\Filament\Admin\Clusters\Administration\Resources;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminStaffAssignmentResource\Pages;
use App\Models\Admin\AdminStaffAssignment;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class AdminStaffAssignmentResource extends Resource
{
    protected static ?string $model = AdminStaffAssignment::class;

    protected static ?string $cluster = Administration::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Staff Assignments';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Assignment Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('academic_year_id')
                            ->label('Academic Year')
                            ->relationship('academicYear', 'name_en')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('staff_id')
                            ->label('Staff')
                            ->relationship('staff', 'first_name_en')
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(
                                static fn ($record): string => trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? '')) ?: ($record->emp_no ?? 'Staff')
                            )
                            ->required(),
                        Forms\Components\Select::make('post_id')
                            ->label('Post')
                            ->relationship('post', 'name_en')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->unique(
                                ignoreRecord: true,
                                modifyRuleUsing: static fn (Unique $rule, callable $get) => $rule
                                    ->where('staff_id', $get('staff_id'))
                                    ->where('academic_year_id', $get('academic_year_id'))
                            ),
                        Forms\Components\Select::make('department_id')
                            ->label('Department')
                            ->relationship('department', 'name_en')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\DatePicker::make('from_date')
                            ->label('From Date')
                            ->nullable(),
                        Forms\Components\DatePicker::make('to_date')
                            ->label('To Date')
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
                Tables\Columns\TextColumn::make('staff')
                    ->label('Staff')
                    ->formatStateUsing(
                        static fn ($record): ?string => $record->staff
                            ? trim(($record->staff->first_name_en ?? '').' '.($record->staff->last_name_en ?? ''))
                            : null
                    )
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('post.name_en')
                    ->label('Post')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('academicYear.name_en')
                    ->label('Academic Year')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('department.name_en')
                    ->label('Department')
                    ->toggleable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('status')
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
                    ->modalHeading('Delete staff assignment')
                    ->modalDescription('This will soft-delete the assignment record.')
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
            'index' => Pages\ListAdminStaffAssignments::route('/'),
            'create' => Pages\CreateAdminStaffAssignment::route('/create'),
            'view' => Pages\ViewAdminStaffAssignment::route('/{record}'),
            'edit' => Pages\EditAdminStaffAssignment::route('/{record}/edit'),
        ];
    }
}
