<?php

namespace App\Filament\Admin\Clusters\Administration\Resources;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminSchoolCalenderResource\Pages;
use App\Models\Admin\AdminSchoolCalender;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AdminSchoolCalenderResource extends Resource
{
    protected static ?string $model = AdminSchoolCalender::class;

    protected static ?string $cluster = Administration::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-calendar';

    protected static ?int $navigationSort = 66;

    protected static ?string $navigationLabel = 'School Calendar';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Event Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\DatePicker::make('date')
                            ->label('Date')
                            ->native(false)
                            ->required(),
                        Forms\Components\Select::make('type')
                            ->label('Type')
                            ->options([
                                'curriculum' => 'Curriculum',
                                'co_curriculum' => 'Co-Curriculum',
                                'administration' => 'Administration',
                                'other' => 'Other',
                            ])
                            ->native(false)
                            ->required(),
                        Forms\Components\TextInput::make('title_en')
                            ->label('Title (EN)')
                            ->required()
                            ->maxLength(191),
                        Forms\Components\TextInput::make('title_ta')
                            ->label('Title (TA)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('title_si')
                            ->label('Title (SI)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('title_ta_ttf')
                            ->label('Title (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('title_si_ttf')
                            ->label('Title (SI TTF)')
                            ->maxLength(191),
                    ]),
                Components\Section::make('Schedule & Logistics')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TimePicker::make('start_time')
                            ->label('Start Time')
                            ->seconds(false),
                        Forms\Components\TimePicker::make('end_time')
                            ->label('End Time')
                            ->seconds(false),
                        Forms\Components\Select::make('organizer_staff_id')
                            ->label('Organizer')
                            ->relationship('organizer', 'first_name_en')
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(
                                static fn ($record): string => trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? '')) ?: ($record->emp_no ?? 'Staff')
                            )
                            ->placeholder('Select a staff member')
                            ->columnSpanFull(),
                        Forms\Components\Select::make('venue_id')
                            ->label('Venue')
                            ->relationship('venue', 'name_en')
                            ->searchable()
                            ->preload()
                            ->placeholder('Select a venue')
                            ->columnSpanFull(),
                    ]),
                Components\Section::make('Notes')
                    ->schema([
                        Forms\Components\Textarea::make('note')
                            ->label('Note')
                            ->rows(4),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date')
                    ->label('Date')
                    ->date()
                    ->sortable()
                    ->searchable(),
                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'curriculum' => 'Curriculum',
                        'co_curriculum' => 'Co-Curriculum',
                        'administration' => 'Administration',
                        'other' => 'Other',
                        default => $state,
                    })
                    ->sortable(),
                TextColumn::make('title_en')
                    ->label('Title (EN)')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('organizer.full_name')
                    ->label('Organizer')
                    ->toggleable(),
                TextColumn::make('venue.name_en')
                    ->label('Venue')
                    ->toggleable(),
                TextColumn::make('start_time')
                    ->label('Start')
                    ->time('H:i')
                    ->toggleable(),
                TextColumn::make('end_time')
                    ->label('End')
                    ->time('H:i')
                    ->toggleable(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('date', 'desc')
            ->filters([
                SelectFilter::make('type')
                    ->options([
                        'curriculum' => 'Curriculum',
                        'co_curriculum' => 'Co-Curriculum',
                        'administration' => 'Administration',
                        'other' => 'Other',
                    ]),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete event')
                    ->modalDescription('This will soft-delete the school calendar event.')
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
            'index' => Pages\ListAdminSchoolCalenders::route('/'),
            'create' => Pages\CreateAdminSchoolCalender::route('/create'),
            'view' => Pages\ViewAdminSchoolCalender::route('/{record}'),
            'edit' => Pages\EditAdminSchoolCalender::route('/{record}/edit'),
        ];
    }
}
