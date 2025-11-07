<?php

namespace App\Filament\Admin\Clusters\Administration\Resources;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminCalendarOverrideResource\Pages;
use App\Models\Admin\AdminCalendarOverride;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AdminCalendarOverrideResource extends Resource
{
    protected static ?string $model = AdminCalendarOverride::class;

    protected static ?string $cluster = Administration::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static ?int $navigationSort = 65;

    protected static ?string $navigationLabel = 'Calendar Overrides';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Override Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('master_academic_year_id')
                            ->label('Academic Year')
                            ->relationship('academicYear', 'year_code')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\Select::make('school_type')
                            ->label('School Type')
                            ->options([
                                'All' => 'All Schools',
                                'Muslim' => 'Muslim Schools',
                                'Sinhala_Tamil' => 'Sinhala / Tamil Schools',
                            ])
                            ->native(false)
                            ->required(),
                        Forms\Components\DatePicker::make('date')
                            ->label('Date')
                            ->native(false)
                            ->required(),
                        Forms\Components\Toggle::make('is_school_day')
                            ->label('Is School Day')
                            ->required(),
                    ]),
                Components\Section::make('Reason')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('reason_en')
                            ->label('Reason (EN)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('reason_ta')
                            ->label('Reason (TA)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('reason_si')
                            ->label('Reason (SI)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('reason_ta_ttf')
                            ->label('Reason (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('reason_si_ttf')
                            ->label('Reason (SI TTF)')
                            ->maxLength(191),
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
                TextColumn::make('school_type')
                    ->label('School Type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'All' => 'All Schools',
                        'Muslim' => 'Muslim Schools',
                        'Sinhala_Tamil' => 'Sinhala / Tamil Schools',
                        default => $state,
                    })
                    ->sortable(),
                TextColumn::make('date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                IconColumn::make('is_school_day')
                    ->label('School Day')
                    ->boolean(),
                TextColumn::make('reason_en')
                    ->label('Reason (EN)')
                    ->toggleable()
                    ->wrap(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('date', 'desc')
            ->filters([
                SelectFilter::make('school_type')
                    ->options([
                        'All' => 'All Schools',
                        'Muslim' => 'Muslim Schools',
                        'Sinhala_Tamil' => 'Sinhala / Tamil Schools',
                    ]),
                SelectFilter::make('master_academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'year_code'),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete override')
                    ->modalDescription('This will soft-delete the calendar override entry.')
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
            'index' => Pages\ListAdminCalendarOverrides::route('/'),
            'create' => Pages\CreateAdminCalendarOverride::route('/create'),
            'view' => Pages\ViewAdminCalendarOverride::route('/{record}'),
            'edit' => Pages\EditAdminCalendarOverride::route('/{record}/edit'),
        ];
    }
}
