<?php

namespace App\Filament\Admin\Clusters\Reports\Resources;

use App\Filament\Admin\Clusters\Reports\Reports;
use App\Filament\Admin\Clusters\Reports\Resources\ReportDefinitionResource\Pages;
use App\Filament\Admin\Clusters\Reports\Resources\ReportDefinitionResource\RelationManagers\ColumnsRelationManager;
use App\Filament\Admin\Clusters\Reports\Resources\ReportDefinitionResource\RelationManagers\FiltersRelationManager;
use App\Filament\Admin\Clusters\Reports\Resources\ReportDefinitionResource\RelationManagers\SortsRelationManager;
use App\Models\Report\ReportDefinition;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class ReportDefinitionResource extends Resource
{
    protected static ?string $model = ReportDefinition::class;

    protected static ?string $cluster = Reports::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Definitions';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Definition Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('definition_code')
                            ->label('Code')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true),
                        Forms\Components\Select::make('status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                            ])
                            ->default('active')
                            ->native(false),
                        Forms\Components\Select::make('template_id')
                            ->label('Template')
                            ->relationship('template', 'name_en')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('data_source_class')
                            ->label('Data Source Class')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('render_engine')
                            ->label('Render Engine')
                            ->options([
                                'snappy' => 'Snappy PDF',
                                'dompdf' => 'DOMPDF',
                            ])
                            ->default('snappy')
                            ->native(false),
                    ]),
                Components\Section::make('Names')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name_en')
                            ->label('Name (EN)')
                            ->required()
                            ->maxLength(200),
                        Forms\Components\TextInput::make('name_ta')
                            ->label('Name (TA)')
                            ->maxLength(200),
                        Forms\Components\TextInput::make('name_si')
                            ->label('Name (SI)')
                            ->maxLength(200),
                        Forms\Components\TextInput::make('name_ta_ttf')
                            ->label('Name (TA TTF)')
                            ->maxLength(200),
                        Forms\Components\TextInput::make('name_si_ttf')
                            ->label('Name (SI TTF)')
                            ->maxLength(200),
                    ]),
                Components\Section::make('Descriptions')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('description_en')
                            ->label('Description (EN)')
                            ->rows(3),
                        Forms\Components\Textarea::make('description_ta')
                            ->label('Description (TA)')
                            ->rows(3),
                        Forms\Components\Textarea::make('description_si')
                            ->label('Description (SI)')
                            ->rows(3),
                        Forms\Components\Textarea::make('description_ta_ttf')
                            ->label('Description (TA TTF)')
                            ->rows(3),
                        Forms\Components\Textarea::make('description_si_ttf')
                            ->label('Description (SI TTF)')
                            ->rows(3),
                    ]),
                Components\Section::make('Output Options')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('output_filename_pattern')
                            ->label('Filename Pattern')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('view_path_override')
                            ->label('View Override')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('default_params')
                            ->label('Default Params JSON')
                            ->rows(4)
                            ->helperText('Optional JSON payload for default filters/inputs.'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('definition_code')
                    ->label('Code')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->wrap()
                    ->searchable(),
                Tables\Columns\TextColumn::make('template.name_en')
                    ->label('Template')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('data_source_class')
                    ->label('Data Source')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('render_engine')
                    ->label('Engine')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => $state === 'active' ? 'success' : 'gray')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ]),
                Tables\Filters\SelectFilter::make('render_engine')
                    ->label('Engine')
                    ->options([
                        'snappy' => 'Snappy',
                        'dompdf' => 'DOMPDF',
                    ]),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete definition')
                    ->modalDescription('This will soft-delete the definition.')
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
            ColumnsRelationManager::class,
            FiltersRelationManager::class,
            SortsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReportDefinitions::route('/'),
            'create' => Pages\CreateReportDefinition::route('/create'),
            'view' => Pages\ViewReportDefinition::route('/{record}'),
            'edit' => Pages\EditReportDefinition::route('/{record}/edit'),
        ];
    }
}
