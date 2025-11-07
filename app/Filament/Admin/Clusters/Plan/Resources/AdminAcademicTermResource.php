<?php

namespace App\Filament\Admin\Clusters\Plan\Resources;

use App\Filament\Admin\Clusters\Plan\Plan;
use App\Filament\Admin\Clusters\Plan\Resources\AdminAcademicTermResource\Pages;
use App\Models\Admin\AdminAcademicTerm;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AdminAcademicTermResource extends Resource
{
    protected static ?string $model = AdminAcademicTerm::class;

    protected static ?string $cluster = Plan::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 61;

    protected static ?string $navigationLabel = 'Academic Terms';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Term Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('circular_log_id')
                            ->label('Circular')
                            ->relationship('circularLog', 'circular_number')
                            ->getOptionLabelFromRecordUsing(fn ($record): string => sprintf('%s (%s)', $record->circular_number, $record->academicYear?->year_code ?? 'N/A'))
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\TextInput::make('term_number')
                            ->label('Term #')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(4)
                            ->required(),
                        Forms\Components\TextInput::make('phase_number')
                            ->label('Phase #')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(10)
                            ->required(),
                        Forms\Components\DatePicker::make('start_date')
                            ->label('Start Date')
                            ->native(false)
                            ->required(),
                        Forms\Components\DatePicker::make('end_date')
                            ->label('End Date')
                            ->native(false)
                            ->afterOrEqual('start_date')
                            ->required(),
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
                TextColumn::make('term_number')
                    ->label('Term')
                    ->sortable(),
                TextColumn::make('phase_number')
                    ->label('Phase')
                    ->sortable(),
                TextColumn::make('start_date')
                    ->label('Starts')
                    ->date()
                    ->sortable(),
                TextColumn::make('end_date')
                    ->label('Ends')
                    ->date()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('start_date')
            ->filters([
                SelectFilter::make('circular_log_id')
                    ->label('Circular')
                    ->relationship('circularLog', 'circular_number'),
                SelectFilter::make('term_number')
                    ->options(fn () => AdminAcademicTerm::query()
                        ->distinct()
                        ->orderBy('term_number')
                        ->pluck('term_number', 'term_number')
                        ->toArray()),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete term')
                    ->modalDescription('This will soft-delete the selected term phase.')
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
            'index' => Pages\ListAdminAcademicTerms::route('/'),
            'create' => Pages\CreateAdminAcademicTerm::route('/create'),
            'view' => Pages\ViewAdminAcademicTerm::route('/{record}'),
            'edit' => Pages\EditAdminAcademicTerm::route('/{record}/edit'),
        ];
    }
}
