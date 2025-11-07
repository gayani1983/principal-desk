<?php

namespace App\Filament\Admin\Clusters\Projects\Resources;

use App\Filament\Admin\Clusters\Projects;
use App\Filament\Admin\Clusters\Projects\Resources\ProjectReportResource\Pages;
use App\Models\Project\ProjectReport;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ProjectReportResource extends Resource
{
    protected static ?string $model = ProjectReport::class;

    protected static ?string $cluster = Projects::class;

    protected static ?string $navigationLabel = 'Reports';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Report Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('project_id')
                            ->label('Project')
                            ->relationship('project', 'title_en')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\DatePicker::make('report_date')
                            ->label('Report Date')
                            ->required(),
                    ]),
                Components\Section::make('Titles')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('title_en')
                            ->label('Title (EN)')
                            ->required()
                            ->maxLength(191),
                        Forms\Components\TextInput::make('title_ta_uni')
                            ->label('Title (TA)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('title_si_uni')
                            ->label('Title (SI)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('title_ta_ttf')
                            ->label('Title (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('title_si_ttf')
                            ->label('Title (SI TTF)')
                            ->maxLength(191),
                    ]),
                Components\Section::make('Body')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('body_en')
                            ->label('Body (EN)')
                            ->rows(5),
                        Forms\Components\Textarea::make('body_ta_uni')
                            ->label('Body (TA)')
                            ->rows(5),
                        Forms\Components\Textarea::make('body_si_uni')
                            ->label('Body (SI)')
                            ->rows(5),
                        Forms\Components\Textarea::make('body_ta_ttf')
                            ->label('Body (TA TTF)')
                            ->rows(5),
                        Forms\Components\Textarea::make('body_si_ttf')
                            ->label('Body (SI TTF)')
                            ->rows(5),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('project.title_en')
                    ->label('Project')
                    ->wrap()
                    ->searchable(),
                Tables\Columns\TextColumn::make('report_date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('title_en')
                    ->label('Title (EN)')
                    ->wrap()
                    ->searchable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('project_id')
                    ->label('Project')
                    ->relationship('project', 'title_en'),
                Tables\Filters\Filter::make('recent')
                    ->label('Last 30 Days')
                    ->query(fn ($query) => $query->whereDate('report_date', '>=', now()->subDays(30))),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete report')
                    ->modalDescription('This will soft-delete the project report.')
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
            'index' => Pages\ListProjectReports::route('/'),
            'create' => Pages\CreateProjectReport::route('/create'),
            'view' => Pages\ViewProjectReport::route('/{record}'),
            'edit' => Pages\EditProjectReport::route('/{record}/edit'),
        ];
    }
}
