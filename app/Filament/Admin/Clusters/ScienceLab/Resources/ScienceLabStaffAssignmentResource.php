<?php

namespace App\Filament\Admin\Clusters\ScienceLab\Resources;

use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStaffAssignmentResource\Pages;
use App\Filament\Admin\Clusters\ScienceLab\ScienceLab;
use App\Models\MasterStaff;
use App\Models\ScienceLab\ScienceLabStaffAssignment;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Arr;

class ScienceLabStaffAssignmentResource extends Resource
{
    protected static ?string $model = ScienceLabStaffAssignment::class;

    protected static ?string $modelLabel = 'Lab Staff Assignment';

    protected static ?string $pluralModelLabel = 'Lab Staff Assignments';

    protected static ?string $cluster = ScienceLab::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-user-group';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Staff Role')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('staff_id')
                            ->label('Staff Member')
                            ->relationship('staff', 'first_name_en')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->getOptionLabelFromRecordUsing(static fn (MasterStaff $record): string => self::formatStaffLabel($record)),
                        Forms\Components\DatePicker::make('assigned_date')
                            ->label('Assigned Date')
                            ->native(false)
                            ->closeOnDateSelection()
                            ->required(),
                        Forms\Components\TextInput::make('role_en')
                            ->label('Role (EN)')
                            ->required()
                            ->maxLength(150),
                        Forms\Components\TextInput::make('role_ta_uni')
                            ->label('Role (TA Unicode)')
                            ->maxLength(150),
                        Forms\Components\TextInput::make('role_si_uni')
                            ->label('Role (SI Unicode)')
                            ->maxLength(150),
                        Forms\Components\TextInput::make('role_ta_ttf')
                            ->label('Role (TA TTF)')
                            ->maxLength(150),
                        Forms\Components\TextInput::make('role_si_ttf')
                            ->label('Role (SI TTF)')
                            ->maxLength(150),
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
                TextColumn::make('staff')
                    ->label('Staff Member')
                    ->getStateUsing(static fn (ScienceLabStaffAssignment $record): string => $record->staff ? self::formatStaffLabel($record->staff) : 'Unknown')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('role_en')
                    ->label('Role (EN)')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('assigned_date')
                    ->label('Assigned Date')
                    ->date()
                    ->sortable(),
                TextColumn::make('notes_en')
                    ->label('Notes (EN)')
                    ->limit(50)
                    ->toggleable(),
            ])
            ->defaultSort('assigned_date', 'desc')
            ->filters([
                SelectFilter::make('staff_id')
                    ->label('Staff Member')
                    ->relationship('staff', 'first_name_en'),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete staff assignment')
                    ->modalDescription('This will remove the staff assignment from the science lab cluster.')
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
            'index' => Pages\ListScienceLabStaffAssignments::route('/'),
            'create' => Pages\CreateScienceLabStaffAssignment::route('/create'),
            'edit' => Pages\EditScienceLabStaffAssignment::route('/{record}/edit'),
        ];
    }

    private static function formatStaffLabel(MasterStaff $staff): string
    {
        return trim(Arr::join([
            $staff->emp_no,
            $staff->first_name_en,
            $staff->last_name_en,
        ], ' '));
    }
}
