<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationQualitativeFeedbackResource\Pages;
use App\Filament\Admin\Clusters\Seqi\Seqi as SeqiCluster;
use App\Models\Seqi\EvaluationQualitativeFeedback;
use App\Models\Seqi\EvaluationQuestion;
use App\Models\Seqi\SchoolEvaluation;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class EvaluationQualitativeFeedbackResource extends Resource
{
    protected static ?string $model = EvaluationQualitativeFeedback::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';

    public static function getCluster(): ?string
    {
        return SeqiCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Qualitative Feedback';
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
                    Forms\Components\Select::make('evaluation_question_id')
                        ->label('Evaluation Question')
                        ->relationship('question', 'question_code')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->getOptionLabelFromRecordUsing(static function (EvaluationQuestion $record): string {
                            return $record->question_code.' - '.Str::of(strip_tags((string) $record->question_en))->limit(80);
                        }),
                ]),
            Components\Section::make('Feedback')
                ->columns(1)
                ->schema([
                    Forms\Components\RichEditor::make('areas_to_be_developed')
                        ->label('Areas to be Developed')
                        ->required()
                        ->columnSpanFull(),
                    Forms\Components\RichEditor::make('future_actions')
                        ->label('Future Actions')
                        ->required()
                        ->columnSpanFull(),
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
                Tables\Columns\TextColumn::make('question.question_code')
                    ->label('Question Code')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('question.question_en')
                    ->label('Question (EN)')
                    ->limit(80)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('areas_to_be_developed')
                    ->label('Areas to be Developed')
                    ->formatStateUsing(static fn ($state): string => Str::of(strip_tags((string) $state))->limit(80))
                    ->searchable(),
                Tables\Columns\TextColumn::make('future_actions')
                    ->label('Future Actions')
                    ->formatStateUsing(static fn ($state): string => Str::of(strip_tags((string) $state))->limit(80))
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->before(static function (EvaluationQualitativeFeedback $record): void {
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
                                if ($record instanceof EvaluationQualitativeFeedback) {
                                    $record->deleted_by = Auth::id();
                                    $record->saveQuietly();
                                }
                            }
                        }),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEvaluationQualitativeFeedback::route('/'),
            'create' => Pages\CreateEvaluationQualitativeFeedback::route('/create'),
            'edit' => Pages\EditEvaluationQualitativeFeedback::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Evaluation Qualitative Feedback';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Evaluation Qualitative Feedback';
    }
}
