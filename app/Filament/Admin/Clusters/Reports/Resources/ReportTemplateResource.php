<?php

namespace App\Filament\Admin\Clusters\Reports\Resources;

use App\Filament\Admin\Clusters\Reports\Reports;
use App\Filament\Admin\Clusters\Reports\Resources\ReportTemplateResource\Pages;
use App\Filament\Admin\Clusters\Reports\Resources\ReportTemplateResource\RelationManagers\SectionsRelationManager;
use App\Models\Report\ReportTemplate;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class ReportTemplateResource extends Resource
{
    protected static ?string $model = ReportTemplate::class;

    protected static ?string $cluster = Reports::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Templates';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Template Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('template_code')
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
                        Forms\Components\TextInput::make('view_path')
                            ->label('View Path')
                            ->required()
                            ->maxLength(255),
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
                Components\Section::make('Layout')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Select::make('page_size')
                            ->label('Page Size')
                            ->options([
                                'A5' => 'A5',
                                'A4' => 'A4',
                                'A3' => 'A3',
                                'Letter' => 'Letter',
                                'Legal' => 'Legal',
                                'Custom' => 'Custom',
                            ])
                            ->default('A4')
                            ->native(false),
                        Forms\Components\Select::make('orientation')
                            ->options([
                                'portrait' => 'Portrait',
                                'landscape' => 'Landscape',
                            ])
                            ->default('portrait')
                            ->native(false),
                        Forms\Components\TextInput::make('margin_top_mm')
                            ->label('Top Margin (mm)')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01),
                        Forms\Components\TextInput::make('margin_bottom_mm')
                            ->label('Bottom Margin (mm)')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01),
                        Forms\Components\TextInput::make('margin_left_mm')
                            ->label('Left Margin (mm)')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01),
                        Forms\Components\TextInput::make('margin_right_mm')
                            ->label('Right Margin (mm)')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01),
                        Forms\Components\TextInput::make('page_width_mm')
                            ->label('Page Width (mm)')
                            ->numeric()
                            ->nullable()
                            ->step(0.01),
                        Forms\Components\TextInput::make('page_height_mm')
                            ->label('Page Height (mm)')
                            ->numeric()
                            ->nullable()
                            ->step(0.01),
                    ]),
                Components\Section::make('Options')
                    ->schema([
                        Forms\Components\Textarea::make('options_json')
                            ->label('Options JSON')
                            ->rows(4)
                            ->helperText('Renderer-specific configuration (e.g., DPI, footer spacing).'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('template_code')
                    ->label('Code')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->wrap()
                    ->searchable(),
                Tables\Columns\TextColumn::make('page_size')
                    ->label('Page')
                    ->badge()
                    ->formatStateUsing(fn (string $state, ReportTemplate $record) => $state.' / '.$record->orientation)
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => $state === 'active' ? 'success' : 'gray')
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ]),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete template')
                    ->modalDescription('This will soft-delete the template.')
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
            SectionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReportTemplates::route('/'),
            'create' => Pages\CreateReportTemplate::route('/create'),
            'view' => Pages\ViewReportTemplate::route('/{record}'),
            'edit' => Pages\EditReportTemplate::route('/{record}/edit'),
        ];
    }
}
