<?php

namespace App\Filament\Admin\Clusters\Master\Resources;

use App\Filament\Admin\Clusters\Master;
use App\Filament\Admin\Clusters\Master\Resources\MasterSubsectionResource\Pages;
use App\Filament\Admin\Clusters\Master\Resources\MasterSubsectionResource\RelationManagers\GradesRelationManager;
use App\Models\MasterSubsection;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class MasterSubsectionResource extends Resource
{
    protected static ?string $model = MasterSubsection::class;

    protected static ?string $cluster = Master::class;

    protected static \UnitEnum|string|null $navigationGroup = 'Master';

    protected static ?string $navigationLabel = 'Subsection';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Subsection Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('subsection_code')
                            ->label('Code')
                            ->required()
                            ->maxLength(32)
                            ->unique(ignoreRecord: true),
                        Forms\Components\Select::make('section_id')
                            ->label('Section')
                            ->relationship('section', 'name_en')
                            ->getOptionLabelFromRecordUsing(fn ($record) => trim(($record->section_code ?? '').' '.($record->name_en ?? '')) ?: $record->section_code)
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\Select::make('status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                            ])
                            ->default('active')
                            ->native(false),
                        Forms\Components\TextInput::make('order_no')
                            ->numeric()
                            ->minValue(0)
                            ->columnSpanFull(),
                    ]),
                Components\Section::make('Names')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name_en')
                            ->label('Name (EN)')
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
                Tables\Columns\TextColumn::make('subsection_code')
                    ->label('Code')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('section.section_code')
                    ->label('Section Code')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('section.name_en')
                    ->label('Section Name')
                    ->toggleable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('order_no')
                    ->label('Order')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'active' ? 'success' : 'gray')
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                Tables\Columns\TextColumn::make('deleted_at')
                    ->label('Deleted')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ]),
                Tables\Filters\SelectFilter::make('section')
                    ->label('Section')
                    ->relationship('section', 'name_en')
                    ->searchable(),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete subsection')
                    ->modalDescription('This will soft-delete the record.')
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
            GradesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMasterSubsections::route('/'),
            'create' => Pages\CreateMasterSubsection::route('/create'),
            'view' => Pages\ViewMasterSubsection::route('/{record}'),
            'edit' => Pages\EditMasterSubsection::route('/{record}/edit'),
        ];
    }
}
