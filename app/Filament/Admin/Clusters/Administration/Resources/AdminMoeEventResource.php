<?php

namespace App\Filament\Admin\Clusters\Administration\Resources;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminMoeEventResource\Pages;
use App\Models\Admin\AdminMoeEvent;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AdminMoeEventResource extends Resource
{
    protected static ?string $model = AdminMoeEvent::class;

    protected static ?string $cluster = Administration::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-megaphone';

    protected static ?int $navigationSort = 67;

    protected static ?string $navigationLabel = 'MoE Events';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Event Details')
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
                        Forms\Components\DatePicker::make('start_date')
                            ->label('Start Date')
                            ->native(false)
                            ->required(),
                        Forms\Components\DatePicker::make('end_date')
                            ->label('End Date')
                            ->native(false)
                            ->afterOrEqual('start_date'),
                    ]),
                Components\Section::make('Titles')
                    ->columns(2)
                    ->schema([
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
                Components\Section::make('Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('details_en')
                            ->label('Details (EN)')
                            ->rows(4),
                        Forms\Components\Textarea::make('details_ta')
                            ->label('Details (TA)')
                            ->rows(4),
                        Forms\Components\Textarea::make('details_si')
                            ->label('Details (SI)')
                            ->rows(4),
                        Forms\Components\Textarea::make('details_ta_ttf')
                            ->label('Details (TA TTF)')
                            ->rows(4),
                        Forms\Components\Textarea::make('details_si_ttf')
                            ->label('Details (SI TTF)')
                            ->rows(4),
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
                TextColumn::make('start_date')
                    ->label('Starts')
                    ->date()
                    ->sortable(),
                TextColumn::make('end_date')
                    ->label('Ends')
                    ->date()
                    ->sortable(),
                TextColumn::make('title_en')
                    ->label('Title (EN)')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('start_date', 'desc')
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
                    ->modalHeading('Delete event')
                    ->modalDescription('This will soft-delete the MoE event record.')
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
            'index' => Pages\ListAdminMoeEvents::route('/'),
            'create' => Pages\CreateAdminMoeEvent::route('/create'),
            'view' => Pages\ViewAdminMoeEvent::route('/{record}'),
            'edit' => Pages\EditAdminMoeEvent::route('/{record}/edit'),
        ];
    }
}
