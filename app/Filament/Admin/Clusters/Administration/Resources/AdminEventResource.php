<?php

namespace App\Filament\Admin\Clusters\Administration\Resources;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminEventResource\Pages;
use App\Filament\Admin\Clusters\Administration\Resources\AdminEventResource\RelationManagers\EventParticipantsRelationManager;
use App\Models\Admin\AdminEvent;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class AdminEventResource extends Resource
{
    protected static ?string $model = AdminEvent::class;

    protected static ?string $cluster = Administration::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Events';

    protected static ?int $navigationSort = 8;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Event')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('school_id')
                            ->label('School')
                            ->relationship('school', 'name_en')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('academic_year_id')
                            ->label('Academic Year')
                            ->relationship('academicYear', 'name_en')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('event_code')
                            ->label('Code')
                            ->required()
                            ->maxLength(50)
                            ->unique(
                                ignoreRecord: true,
                                modifyRuleUsing: static fn (Unique $rule, callable $get) => $rule
                                    ->where('academic_year_id', $get('academic_year_id'))
                                    ->where('school_id', $get('school_id'))
                            ),
                        Forms\Components\TextInput::make('title')
                            ->label('Title')
                            ->required()
                            ->maxLength(200)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('description')
                            ->label('Description')
                            ->rows(4)
                            ->columnSpanFull()
                            ->nullable(),
                    ]),
                Components\Section::make('Schedule')
                    ->columns(2)
                    ->schema([
                        Forms\Components\DatePicker::make('event_date')
                            ->label('Event Date')
                            ->required()
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->closeOnDateSelection(),
                        Forms\Components\TimePicker::make('event_time')
                            ->label('Start Time')
                            ->seconds(false)
                            ->nullable(),
                        Forms\Components\TimePicker::make('end_time')
                            ->label('End Time')
                            ->seconds(false)
                            ->nullable()
                            ->rule(static function (callable $get) {
                                return $get('event_time') ? 'after_or_equal:event_time' : null;
                            }),
                        Forms\Components\Toggle::make('all_day')
                            ->label('All Day')
                            ->default(false),
                        Forms\Components\Select::make('venue_id')
                            ->label('Venue')
                            ->relationship('venue', 'name_en')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                    ]),
                Components\Section::make('Ownership')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('organizer_staff_id')
                            ->label('Organizer')
                            ->relationship('organizer', 'first_name_en')
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(
                                static fn ($record): string => trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? '')) ?: ($record->emp_no ?? 'Staff')
                            )
                            ->nullable(),
                        Forms\Components\TextInput::make('responsibility')
                            ->label('Responsibility')
                            ->maxLength(200)
                            ->nullable(),
                        Forms\Components\Select::make('event_type')
                            ->label('Type')
                            ->options([
                                'academic' => 'Academic',
                                'exam' => 'Exam',
                                'sports' => 'Sports',
                                'meeting' => 'Meeting',
                                'ceremony' => 'Ceremony',
                                'other' => 'Other',
                            ])
                            ->default('other')
                            ->native(false),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'planned' => 'Planned',
                                'ongoing' => 'Ongoing',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled',
                            ])
                            ->default('planned')
                            ->native(false),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('event_code')
                    ->label('Code')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Title')
                    ->wrap()
                    ->searchable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('event_date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\IconColumn::make('all_day')
                    ->label('All Day')
                    ->boolean(),
                Tables\Columns\TextColumn::make('event_type')
                    ->label('Type')
                    ->badge()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'planned' => 'info',
                        'ongoing' => 'warning',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('school.name_en')
                    ->label('School')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('academicYear.name_en')
                    ->label('Academic Year')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('school_id')
                    ->label('School')
                    ->relationship('school', 'name_en')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'name_en')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('event_type')
                    ->label('Type')
                    ->options([
                        'academic' => 'Academic',
                        'exam' => 'Exam',
                        'sports' => 'Sports',
                        'meeting' => 'Meeting',
                        'ceremony' => 'Ceremony',
                        'other' => 'Other',
                    ]),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'planned' => 'Planned',
                        'ongoing' => 'Ongoing',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete event')
                    ->modalDescription('This will remove the event and its participants.')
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
            EventParticipantsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAdminEvents::route('/'),
            'create' => Pages\CreateAdminEvent::route('/create'),
            'view' => Pages\ViewAdminEvent::route('/{record}'),
            'edit' => Pages\EditAdminEvent::route('/{record}/edit'),
        ];
    }
}
