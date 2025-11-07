<?php

namespace App\Filament\Admin\Clusters\Projects\Resources;

use App\Filament\Admin\Clusters\Projects;
use App\Filament\Admin\Clusters\Projects\Resources\ProjectResource\Pages;
use App\Filament\Admin\Clusters\Projects\Resources\ProjectResource\RelationManagers\BudgetsRelationManager;
use App\Filament\Admin\Clusters\Projects\Resources\ProjectResource\RelationManagers\MembersRelationManager;
use App\Filament\Admin\Clusters\Projects\Resources\ProjectResource\RelationManagers\ReportsRelationManager;
use App\Models\MasterStaff;
use App\Models\Project\Project;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $cluster = Projects::class;

    protected static ?string $navigationLabel = 'Projects';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-briefcase';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Project Details')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Select::make('master_academic_year_id')
                            ->label('Academic Year')
                            ->relationship('academicYear', 'name_en')
                            ->searchable()
                            ->required()
                            ->preload(),
                        Forms\Components\Select::make('plan_activity_id')
                            ->label('Linked Plan Activity')
                            ->relationship('activity', 'title_en')
                            ->searchable()
                            ->nullable()
                            ->preload(),
                        Forms\Components\Select::make('project_lead_staff_id')
                            ->label('Project Lead')
                            ->relationship('leadStaff', 'first_name_en')
                            ->getOptionLabelFromRecordUsing(fn (MasterStaff $record): string => trim($record->first_name_en.' '.($record->last_name_en ?? '')))
                            ->searchable()
                            ->nullable()
                            ->preload(),
                        Forms\Components\DatePicker::make('start_date')
                            ->label('Start Date')
                            ->required(),
                        Forms\Components\DatePicker::make('completion_date')
                            ->label('Completion Date')
                            ->nullable(),
                        Forms\Components\Select::make('participation_mode')
                            ->label('Participation Mode')
                            ->options([
                                'individual' => 'Individual',
                                'group' => 'Group',
                            ])
                            ->default('individual')
                            ->native(false)
                            ->required(),
                        Forms\Components\Select::make('participant_category')
                            ->label('Participant Category')
                            ->options([
                                'students' => 'Students',
                                'teachers' => 'Teachers',
                                'mixed' => 'Mixed Team',
                                'external' => 'External / Other',
                            ])
                            ->default('students')
                            ->native(false)
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending Approval',
                                'approved' => 'Approved',
                                'rejected' => 'Rejected',
                                'in_progress' => 'In Progress',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled',
                            ])
                            ->default('pending')
                            ->native(false)
                            ->columnSpanFull(),
                    ]),
                Components\Section::make('Titles')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('title_en')
                            ->label('Title (EN)')
                            ->required()
                            ->maxLength(191),
                        Forms\Components\TextInput::make('title_ta_uni')
                            ->label('Title (TA)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('title_si_uni')
                            ->label('Title (SI)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('title_ta_ttf')
                            ->label('Title (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('title_si_ttf')
                            ->label('Title (SI TTF)')
                            ->maxLength(191),
                    ]),
                Components\Section::make('Descriptions')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('description_en')
                            ->label('Description (EN)')
                            ->rows(4),
                        Forms\Components\Textarea::make('description_ta_uni')
                            ->label('Description (TA)')
                            ->rows(4),
                        Forms\Components\Textarea::make('description_si_uni')
                            ->label('Description (SI)')
                            ->rows(4),
                        Forms\Components\Textarea::make('description_ta_ttf')
                            ->label('Description (TA TTF)')
                            ->rows(4),
                        Forms\Components\Textarea::make('description_si_ttf')
                            ->label('Description (SI TTF)')
                            ->rows(4),
                    ]),
                Components\Section::make('Planning Assets')
                    ->schema([
                        Forms\Components\Textarea::make('gantt_chart_json')
                            ->label('Gantt Chart JSON')
                            ->rows(6)
                            ->nullable()
                            ->columnSpanFull()
                            ->rule('json'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title_en')
                    ->label('Project')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('academicYear.name_en')
                    ->label('Academic Year')
                    ->toggleable()
                    ->sortable(),
                TextColumn::make('activity.title_en')
                    ->label('Plan Activity')
                    ->toggleable()
                    ->sortable(),
                TextColumn::make('leadStaff.first_name_en')
                    ->label('Lead')
                    ->formatStateUsing(fn ($state, $record): ?string => $record->leadStaff?->first_name_en && $record->leadStaff?->last_name_en
                        ? trim($record->leadStaff->first_name_en.' '.$record->leadStaff->last_name_en)
                        : $record->leadStaff?->first_name_en)
                    ->toggleable()
                    ->searchable(),
                TextColumn::make('participation_mode')
                    ->label('Mode')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): ?string => $state ? Str::headline($state) : null)
                    ->color(fn (?string $state): string => match ($state) {
                        'group' => 'primary',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('participant_category')
                    ->label('Audience')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): ?string => $state ? Str::headline($state) : null)
                    ->color(fn (?string $state): string => match ($state) {
                        'teachers' => 'info',
                        'mixed' => 'warning',
                        'external' => 'secondary',
                        default => 'success',
                    })
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->label('Status')
                    ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success',
                        'in_progress' => 'info',
                        'cancelled', 'rejected' => 'danger',
                        'approved' => 'primary',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('start_date')
                    ->label('Start')
                    ->date()
                    ->sortable(),
                TextColumn::make('completion_date')
                    ->label('Completion')
                    ->date()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending Approval',
                        'approved' => 'Approved',
                        'rejected' => 'Rejected',
                        'in_progress' => 'In Progress',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),
                SelectFilter::make('participation_mode')
                    ->label('Participation Mode')
                    ->options([
                        'individual' => 'Individual',
                        'group' => 'Group',
                    ]),
                SelectFilter::make('participant_category')
                    ->label('Participant Category')
                    ->options([
                        'students' => 'Students',
                        'teachers' => 'Teachers',
                        'mixed' => 'Mixed Team',
                        'external' => 'External / Other',
                    ]),
                Filter::make('active_year')
                    ->label('Current Academic Year')
                    ->query(fn ($query) => $query->whereHas('academicYear', fn ($subQuery) => $subQuery->current())),
                Filter::make('overdue')
                    ->label('Past Completion Date')
                    ->query(fn ($query) => $query
                        ->whereNull('deleted_at')
                        ->whereNotNull('completion_date')
                        ->whereDate('completion_date', '<', now())
                        ->where('status', '!=', 'completed')),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete project')
                    ->modalDescription('This will soft-delete the project and keep audit history intact.')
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
        return [
            BudgetsRelationManager::class,
            ReportsRelationManager::class,
            MembersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'view' => Pages\ViewProject::route('/{record}'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
