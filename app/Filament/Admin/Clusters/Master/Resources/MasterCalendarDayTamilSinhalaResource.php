<?php

namespace App\Filament\Admin\Clusters\Master\Resources;

use App\Filament\Admin\Clusters\Master;
use App\Filament\Admin\Clusters\Master\Resources\MasterCalendarDayTamilSinhalaResource\Pages;
use App\Models\MasterCalendarDayTamilSinhala;
use Filament\Actions;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MasterCalendarDayTamilSinhalaResource extends Resource
{
    protected static ?string $model = MasterCalendarDayTamilSinhala::class;

    protected static ?string $cluster = Master::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?int $navigationSort = 80;

    protected static ?string $navigationLabel = 'Calendar (Sinhala/Tamil)';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Day Snapshot')
                    ->columns(2)
                    ->schema([
                        Components\Html::make(fn (?MasterCalendarDayTamilSinhala $record): string => view('filament.components.detail-field', [
                            'label' => 'Academic Year',
                            'value' => $record?->academicYear?->year_code ?? '—',
                        ])->render()),
                        Components\Html::make(fn (?MasterCalendarDayTamilSinhala $record): string => view('filament.components.detail-field', [
                            'label' => 'Date',
                            'value' => optional($record?->date)->format('Y-m-d') ?? '—',
                        ])->render()),
                        Components\Html::make(fn (?MasterCalendarDayTamilSinhala $record): string => view('filament.components.detail-field', [
                            'label' => 'Day of Week',
                            'value' => match ($record?->day_of_week) {
                                1 => 'Monday',
                                2 => 'Tuesday',
                                3 => 'Wednesday',
                                4 => 'Thursday',
                                5 => 'Friday',
                                6 => 'Saturday',
                                7 => 'Sunday',
                                default => (string) ($record?->day_of_week ?? '—'),
                            },
                        ])->render()),
                        Components\Html::make(fn (?MasterCalendarDayTamilSinhala $record): string => view('filament.components.detail-field', [
                            'label' => 'Day Type',
                            'value' => ucfirst(str_replace('_', ' ', $record?->day_type ?? '')) ?: '—',
                        ])->render()),
                        Components\Html::make(fn (?MasterCalendarDayTamilSinhala $record): string => view('filament.components.detail-field', [
                            'label' => 'Term #',
                            'value' => $record?->term_number === null ? '—' : (string) $record->term_number,
                        ])->render()),
                        Components\Html::make(fn (?MasterCalendarDayTamilSinhala $record): string => view('filament.components.detail-field', [
                            'label' => 'Phase #',
                            'value' => $record?->phase_number === null ? '—' : (string) $record->phase_number,
                        ])->render()),
                        Components\Html::make(fn (?MasterCalendarDayTamilSinhala $record): string => view('filament.components.detail-field', [
                            'label' => 'Week of Year',
                            'value' => $record?->week_of_year === null ? '—' : (string) $record->week_of_year,
                        ])->render()),
                        Components\Html::make(fn (?MasterCalendarDayTamilSinhala $record): string => view('filament.components.detail-field', [
                            'label' => 'Is School Day',
                            'value' => $record?->is_school_day ? 'Yes' : 'No',
                        ])->render()),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('academicYear.year_code')
                    ->label('Year')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                TextColumn::make('day_of_week')
                    ->label('Day')
                    ->formatStateUsing(fn ($state): string => match ((int) $state) {
                        1 => 'Mon',
                        2 => 'Tue',
                        3 => 'Wed',
                        4 => 'Thu',
                        5 => 'Fri',
                        6 => 'Sat',
                        7 => 'Sun',
                        default => (string) $state,
                    })
                    ->sortable(),
                IconColumn::make('is_school_day')
                    ->label('School Day')
                    ->boolean(),
                TextColumn::make('day_type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst(str_replace('_', ' ', $state)))
                    ->sortable(),
                TextColumn::make('term_number')
                    ->label('Term')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('phase_number')
                    ->label('Phase')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('week_of_year')
                    ->label('Week #')
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('date')
            ->filters([
                SelectFilter::make('day_type')
                    ->options([
                        'school_day' => 'School Day',
                        'weekend' => 'Weekend',
                        'public_holiday' => 'Public Holiday',
                        'term_vacation' => 'Term Vacation',
                    ]),
            ])
            ->recordActions([
                Actions\ViewAction::make(),
            ])
            ->toolbarActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMasterCalendarDayTamilSinhala::route('/'),
            'view' => Pages\ViewMasterCalendarDayTamilSinhala::route('/{record}'),
        ];
    }
}
