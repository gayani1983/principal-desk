<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffServiceHistoryResource\Pages;
use App\Filament\Admin\Clusters\StaffManagement\StaffManagement as StaffManagementCluster;
use App\Models\MasterStaff;
use App\Models\Staff\StaffServiceHistory;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class StaffServiceHistoryResource extends Resource
{
    protected static ?string $model = StaffServiceHistory::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-building-office';

    public static function getCluster(): ?string
    {
        return StaffManagementCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Service History';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Posting Details')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('staff_id')
                        ->label('Staff Member')
                        ->relationship('staff', 'first_name_en')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->getOptionLabelFromRecordUsing(static function (MasterStaff $record): string {
                            $name = trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? ''));

                            return $name !== ''
                                ? ($record->emp_no ? $name.' ['.$record->emp_no.']' : $name)
                                : ($record->emp_no ?? ('Staff #'.$record->getKey()));
                        }),
                    Forms\Components\TextInput::make('school_name')
                        ->label('School / Institution')
                        ->required()
                        ->maxLength(191),
                    Forms\Components\TextInput::make('zone')
                        ->label('Zone')
                        ->maxLength(191),
                    Forms\Components\TextInput::make('province')
                        ->label('Province')
                        ->maxLength(191),
                    Forms\Components\Select::make('scope')
                        ->label('Scope')
                        ->options([
                            'national' => 'National',
                            'provincial' => 'Provincial',
                        ])
                        ->required()
                        ->native(false),
                    Forms\Components\DatePicker::make('from_date')
                        ->label('From Date')
                        ->required()
                        ->native(false),
                    Forms\Components\DatePicker::make('to_date')
                        ->label('To Date')
                        ->native(false)
                        ->helperText('Leave blank if this is the current assignment.')
                        ->rule('after_or_equal:from_date'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('staff.first_name_en')
                    ->label('Staff Member')
                    ->formatStateUsing(static function ($state, StaffServiceHistory $record): string {
                        $staff = $record->staff;

                        if (! $staff) {
                            return 'Staff #'.$record->staff_id;
                        }

                        $name = trim(($staff->first_name_en ?? '').' '.($staff->last_name_en ?? ''));

                        return $staff->emp_no
                            ? ($name !== '' ? $name.' ['.$staff->emp_no.']' : $staff->emp_no)
                            : ($name !== '' ? $name : 'Staff #'.$staff->getKey());
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('school_name')
                    ->label('School / Institution')
                    ->limit(40)
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('from_date')
                    ->label('From')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('to_date')
                    ->label('To')
                    ->date()
                    ->placeholder('Present')
                    ->sortable(),
                Tables\Columns\TextColumn::make('scope')
                    ->badge()
                    ->label('Scope')
                    ->sortable(),
                Tables\Columns\TextColumn::make('zone')
                    ->label('Zone')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('province')
                    ->label('Province')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('projects_count')
                    ->counts('projects')
                    ->label('Projects')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('achievements_count')
                    ->counts('achievements')
                    ->label('Achievements')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('from_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('scope')
                    ->options([
                        'national' => 'National',
                        'provincial' => 'Provincial',
                    ]),
                Tables\Filters\SelectFilter::make('staff_id')
                    ->label('Staff Member')
                    ->relationship('staff', 'first_name_en'),
                TernaryFilter::make('current_assignment')
                    ->label('Current Assignment')
                    ->nullable()
                    ->placeholder('All')
                    ->trueLabel('Current only')
                    ->falseLabel('Past only')
                    ->queries(
                        true: fn ($query) => $query->whereNull('to_date'),
                        false: fn ($query) => $query->whereNotNull('to_date'),
                        blank: fn ($query) => $query,
                    ),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (StaffServiceHistory $record): void {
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
                                if ($record instanceof StaffServiceHistory) {
                                    $record->deleted_by = Auth::id();
                                    $record->saveQuietly();
                                }
                            }
                        }),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStaffServiceHistory::route('/'),
            'create' => Pages\CreateStaffServiceHistory::route('/create'),
            'edit' => Pages\EditStaffServiceHistory::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Service History Entry';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Service History';
    }
}
