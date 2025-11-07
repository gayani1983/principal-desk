<?php

namespace App\Filament\Admin\Clusters\Plan\Resources;

use App\Filament\Admin\Clusters\Plan\Plan;
use App\Filament\Admin\Clusters\Plan\Resources\AdminHolidayResource\Pages;
use App\Models\Admin\AdminHoliday;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AdminHolidayResource extends Resource
{
    protected static ?string $model = AdminHoliday::class;

    protected static ?string $cluster = Plan::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-sparkles';

    protected static ?int $navigationSort = 62;

    protected static ?string $navigationLabel = 'Holidays';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Holiday Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('circular_log_id')
                            ->label('Circular')
                            ->relationship('circularLog', 'circular_number')
                            ->getOptionLabelFromRecordUsing(fn ($record): string => sprintf('%s (%s)', $record->circular_number, $record->academicYear?->year_code ?? 'N/A'))
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\DatePicker::make('date')
                            ->label('Holiday Date')
                            ->native(false)
                            ->required(),
                        Forms\Components\Select::make('holiday_type')
                            ->label('Holiday Type')
                            ->options([
                                'public' => 'Public',
                                'poya' => 'Poya',
                                'bank' => 'Bank',
                                'special_event' => 'Special Event',
                            ])
                            ->native(false)
                            ->required(),
                    ]),
                Components\Section::make('Holiday Names')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name_en')
                            ->label('Name (EN)')
                            ->required()
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_ta')
                            ->label('Name (TA)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_si')
                            ->label('Name (SI)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_ta_ttf')
                            ->label('Name (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_si_ttf')
                            ->label('Name (SI TTF)')
                            ->maxLength(191),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('circularLog.academicYear.year_code')
                    ->label('Year')
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('circularLog.circular_number')
                    ->label('Circular')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                TextColumn::make('holiday_type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'public' => 'Public',
                        'poya' => 'Poya',
                        'bank' => 'Bank',
                        'special_event' => 'Special Event',
                        default => $state,
                    })
                    ->sortable(),
                TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('date')
            ->filters([
                SelectFilter::make('circular_log_id')
                    ->label('Circular')
                    ->relationship('circularLog', 'circular_number'),
                SelectFilter::make('holiday_type')
                    ->options([
                        'public' => 'Public',
                        'poya' => 'Poya',
                        'bank' => 'Bank',
                        'special_event' => 'Special Event',
                    ]),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete holiday')
                    ->modalDescription('This will soft-delete the selected holiday record.')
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
            'index' => Pages\ListAdminHolidays::route('/'),
            'create' => Pages\CreateAdminHoliday::route('/create'),
            'view' => Pages\ViewAdminHoliday::route('/{record}'),
            'edit' => Pages\EditAdminHoliday::route('/{record}/edit'),
        ];
    }
}
