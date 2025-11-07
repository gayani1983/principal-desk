<?php

namespace App\Filament\Admin\Clusters\Inventory\Resources;

use App\Filament\Admin\Clusters\Inventory\Inventory as InventoryCluster;
use App\Filament\Admin\Clusters\Inventory\Resources\InventoryBoardOfSurveyResource\Pages;
use App\Filament\Admin\Clusters\Inventory\Resources\InventoryBoardOfSurveyResource\RelationManagers\DetailsRelationManager;
use App\Models\Inventory\InventoryBoardOfSurvey;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class InventoryBoardOfSurveyResource extends Resource
{
    protected static ?string $model = InventoryBoardOfSurvey::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    public static function getCluster(): ?string
    {
        return InventoryCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Board of Survey';
    }

    public static function form(Schema $schema): Schema
    {
        $statusOptions = [
            'pending' => 'Pending',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'approved' => 'Approved',
        ];

        return $schema->schema([
            Components\Section::make('Survey Details')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('academic_year_id')
                        ->label('Academic Year')
                        ->relationship('academicYear', 'name_en')
                        ->required()
                        ->searchable()
                        ->preload(),
                    Forms\Components\Select::make('section_id')
                        ->label('Section')
                        ->relationship('section', 'name_en')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->unique(
                            table: 'inventory_board_of_surveys',
                            column: 'section_id',
                            ignorable: fn (?InventoryBoardOfSurvey $record) => $record,
                            modifyRuleUsing: fn ($rule, callable $get) => $rule->where('academic_year_id', $get('academic_year_id') ?? 0)
                        ),
                    Forms\Components\DatePicker::make('survey_date')
                        ->label('Survey Date')
                        ->required()
                        ->closeOnDateSelection(),
                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options($statusOptions)
                        ->default('pending')
                        ->required()
                        ->native(false),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        $statusOptions = [
            'pending' => 'Pending',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'approved' => 'Approved',
        ];

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('academicYear.name_en')
                    ->label('Academic Year')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('section.name_en')
                    ->label('Section')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('survey_date')
                    ->label('Survey Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): ?string => $state ? ($statusOptions[$state] ?? $state) : null)
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('survey_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'name_en'),
                Tables\Filters\SelectFilter::make('section_id')
                    ->label('Section')
                    ->relationship('section', 'name_en'),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options($statusOptions),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->recordActions([
                Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('academicYear.name_en')->label('Academic Year'),
                        InfolistComponents\TextEntry::make('section.name_en')->label('Section'),
                        InfolistComponents\TextEntry::make('survey_date')->label('Survey Date')->date(),
                        InfolistComponents\TextEntry::make('status')
                            ->label('Status')
                            ->formatStateUsing(fn (?string $state): ?string => $state ? ($statusOptions[$state] ?? $state) : null),
                    ]),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (InventoryBoardOfSurvey $record): void {
                        $record->deleted_by = Auth::id();
                        $record->saveQuietly();
                    })
                    ->color('danger'),
                Actions\RestoreAction::make(),
                Actions\ForceDeleteAction::make()
                    ->requiresConfirmation(),
            ])
            ->toolbarActions([
                Actions\CreateAction::make(),
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->before(static function ($records): void {
                            foreach ($records as $record) {
                                if ($record instanceof InventoryBoardOfSurvey) {
                                    $record->deleted_by = Auth::id();
                                    $record->saveQuietly();
                                }
                            }
                        }),
                    Actions\RestoreBulkAction::make(),
                    Actions\ForceDeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            DetailsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInventoryBoardOfSurveys::route('/'),
            'create' => Pages\CreateInventoryBoardOfSurvey::route('/create'),
            'edit' => Pages\EditInventoryBoardOfSurvey::route('/{record}/edit'),
        ];
    }

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }

    public static function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
