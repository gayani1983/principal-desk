<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationScoreResource\Pages;
use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationScoreResource\RelationManagers\EvidenceLinksRelationManager;
use App\Filament\Admin\Clusters\Seqi\Seqi as SeqiCluster;
use App\Models\Seqi\EvaluationIndicator;
use App\Models\Seqi\EvaluationScore;
use App\Models\Seqi\SchoolEvaluation;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class EvaluationScoreResource extends Resource
{
    protected static ?string $model = EvaluationScore::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-presentation-chart-line';

    public static function getCluster(): ?string
    {
        return SeqiCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Scores';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Context')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('school_evaluation_id')
                        ->label('School Evaluation')
                        ->relationship('schoolEvaluation', 'year')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->getOptionLabelFromRecordUsing(static function (SchoolEvaluation $record): string {
                            return sprintf('%d (%s)', $record->year, ucfirst(str_replace('_', ' ', $record->status)));
                        }),
                    Forms\Components\Select::make('evaluation_indicator_id')
                        ->label('Indicator')
                        ->relationship('indicator', 'indicator_code')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->getOptionLabelFromRecordUsing(static function (EvaluationIndicator $record): string {
                            $criterion = $record->criterion;
                            $code = $record->indicator_code;
                            $name = $criterion?->name_en;
                            $description = $record->description_en;

                            return $code.' - '.($name ?? $description);
                        }),
                ]),
            Components\Section::make('Score Entry')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('score')
                        ->label('Score')
                        ->options([
                            '1' => '1 - Very Weak',
                            '2' => '2 - Weak',
                            '3' => '3 - Satisfactory',
                            '4' => '4 - Good',
                            '5' => '5 - Very Good',
                            '6' => '6 - Excellent',
                        ])
                        ->required()
                        ->native(false),
                    Forms\Components\Textarea::make('evaluator_notes')
                        ->label('Evaluator Notes')
                        ->rows(5),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('schoolEvaluation.year')
                    ->label('Year')
                    ->sortable(),
                Tables\Columns\TextColumn::make('schoolEvaluation.status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(static fn (string $state): string => ucfirst(str_replace('_', ' ', $state))),
                Tables\Columns\TextColumn::make('indicator.indicator_code')
                    ->label('Indicator')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('score')
                    ->label('Score')
                    ->badge()
                    ->color(static function ($state): string {
                        $score = (int) $state;

                        return match (true) {
                            $score >= 5 => 'success',
                            $score >= 3 => 'warning',
                            default => 'danger',
                        };
                    }),
                Tables\Columns\TextColumn::make('evaluator_notes')
                    ->label('Notes')
                    ->limit(50)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->before(static function (EvaluationScore $record): void {
                        $record->deleted_by = Auth::id();
                        $record->saveQuietly();
                    }),
            ])
            ->toolbarActions([
                Actions\CreateAction::make(),
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->before(static function ($records): void {
                            foreach ($records as $record) {
                                if ($record instanceof EvaluationScore) {
                                    $record->deleted_by = Auth::id();
                                    $record->saveQuietly();
                                }
                            }
                        }),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            EvidenceLinksRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvaluationScores::route('/'),
            'create' => Pages\CreateEvaluationScore::route('/create'),
            'edit' => Pages\EditEvaluationScore::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Evaluation Score';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Evaluation Scores';
    }
}
