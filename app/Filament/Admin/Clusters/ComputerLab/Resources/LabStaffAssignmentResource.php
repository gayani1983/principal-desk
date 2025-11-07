<?php

namespace App\Filament\Admin\Clusters\ComputerLab\Resources;

use App\Filament\Admin\Clusters\ComputerLab\ComputerLab;
use App\Filament\Admin\Clusters\ComputerLab\Resources\LabStaffAssignmentResource\Pages;
use App\Models\Lab\LabStaffAssignment;
use App\Models\MasterStaff;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Arr;

class LabStaffAssignmentResource extends Resource
{
    protected static ?string $model = LabStaffAssignment::class;

    protected static ?string $modelLabel = 'Lab Staff Assignment';

    protected static ?string $pluralModelLabel = 'Lab Staff Assignments';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-user-circle';

    protected static ?string $cluster = ComputerLab::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Assignment Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('staff_id')
                            ->label('Staff Member')
                            ->relationship('staff', 'first_name_en')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->getOptionLabelFromRecordUsing(fn (MasterStaff $record): string => static::formatStaffLabel($record)),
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
                        Forms\Components\DatePicker::make('assigned_date')
                            ->label('Assigned Date')
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->nullable(),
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
                Tables\Columns\TextColumn::make('staff_name')
                    ->label('Staff Member')
                    ->getStateUsing(fn (LabStaffAssignment $record): ?string => $record->staff ? static::formatStaffLabel($record->staff) : null)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('role_en')
                    ->label('Role')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('assigned_date')
                    ->label('Assigned')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('assigned_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('staff_id')
                    ->label('Staff Member')
                    ->relationship('staff', 'first_name_en')
                    ->getOptionLabelFromRecordUsing(fn (MasterStaff $record): string => static::formatStaffLabel($record)),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete assignment')
                    ->modalDescription('This will unassign the staff member from the lab role.')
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
            'index' => Pages\ListLabStaffAssignments::route('/'),
            'create' => Pages\CreateLabStaffAssignment::route('/create'),
            'edit' => Pages\EditLabStaffAssignment::route('/{record}/edit'),
        ];
    }

    protected static function formatStaffLabel(MasterStaff $staff): string
    {
        return trim(Arr::join([
            $staff->emp_no,
            $staff->first_name_en,
            $staff->last_name_en,
        ], ' '));
    }

    public static function getGloballySearchableAttributes(): array
    {
        return [
            'role_en',
            'staff.first_name_en',
            'staff.last_name_en',
            'staff.emp_no',
        ];
    }
}
