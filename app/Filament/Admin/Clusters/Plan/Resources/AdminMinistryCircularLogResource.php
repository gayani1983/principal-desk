<?php

namespace App\Filament\Admin\Clusters\Plan\Resources;

use App\Filament\Admin\Clusters\Plan\Plan;
use App\Filament\Admin\Clusters\Plan\Resources\AdminMinistryCircularLogResource\Pages;
use App\Models\Admin\AdminMinistryCircularLog;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AdminMinistryCircularLogResource extends Resource
{
    protected static ?string $model = AdminMinistryCircularLog::class;

    protected static ?string $cluster = Plan::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?int $navigationSort = 60;

    protected static ?string $navigationLabel = 'Ministry Circulars';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Circular Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('master_academic_year_id')
                            ->label('Academic Year')
                            ->relationship('academicYear', 'year_code')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\TextInput::make('circular_number')
                            ->label('Circular Number')
                            ->required()
                            ->maxLength(191),
                        Forms\Components\Select::make('school_type')
                            ->label('School Type')
                            ->options([
                                'sinhala_tamil' => 'Sinhala / Tamil',
                                'muslim' => 'Muslim',
                            ])
                            ->native(false)
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'active' => 'Active',
                                'archived' => 'Archived',
                            ])
                            ->default('active')
                            ->native(false)
                            ->required(),
                        Forms\Components\Select::make('replaced_circular_log_id')
                            ->label('Replaces Circular')
                            ->relationship('replacedCircular', 'circular_number')
                            ->searchable()
                            ->preload()
                            ->placeholder('None')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('academicYear.year_code')
                    ->label('Academic Year')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('circular_number')
                    ->label('Circular')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('school_type')
                    ->label('School Type')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'sinhala_tamil' => 'Sinhala / Tamil',
                        'muslim' => 'Muslim',
                        default => $state,
                    })
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'active' ? 'success' : 'gray')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                SelectFilter::make('school_type')
                    ->options([
                        'sinhala_tamil' => 'Sinhala / Tamil',
                        'muslim' => 'Muslim',
                    ]),
                SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'archived' => 'Archived',
                    ]),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete circular')
                    ->modalDescription('This will soft-delete the circular log entry.')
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
            'index' => Pages\ListAdminMinistryCircularLogs::route('/'),
            'create' => Pages\CreateAdminMinistryCircularLog::route('/create'),
            'view' => Pages\ViewAdminMinistryCircularLog::route('/{record}'),
            'edit' => Pages\EditAdminMinistryCircularLog::route('/{record}/edit'),
        ];
    }
}
