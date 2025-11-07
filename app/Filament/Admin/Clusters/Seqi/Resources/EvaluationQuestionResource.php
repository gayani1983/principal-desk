<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationQuestionResource\Pages;
use App\Filament\Admin\Clusters\Seqi\Seqi as SeqiCluster;
use App\Models\Seqi\EvaluationField;
use App\Models\Seqi\EvaluationQuestion;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class EvaluationQuestionResource extends Resource
{
    protected static ?string $model = EvaluationQuestion::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-question-mark-circle';

    public static function getCluster(): ?string
    {
        return SeqiCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Questions';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Question Metadata')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('evaluation_field_id')
                        ->label('Evaluation Field')
                        ->relationship('field', 'name_en')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->getOptionLabelFromRecordUsing(static function (EvaluationField $record): string {
                            return sprintf('%d - %s', $record->field_number, $record->name_en);
                        }),
                    Forms\Components\TextInput::make('question_code')
                        ->label('Question Code')
                        ->required()
                        ->maxLength(32)
                        ->unique(ignoreRecord: true),
                ]),
            Components\Section::make('Questions')
                ->columns(1)
                ->schema([
                    Forms\Components\RichEditor::make('question_en')
                        ->label('Question (EN)')
                        ->required()
                        ->columnSpanFull(),
                    Forms\Components\RichEditor::make('question_si')
                        ->label('Question (SI)')
                        ->columnSpanFull(),
                    Forms\Components\RichEditor::make('question_ta')
                        ->label('Question (TA)')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('field.field_number')
                    ->label('Field #')
                    ->sortable()
                    ->formatStateUsing(static function ($state, EvaluationQuestion $record): string {
                        $field = $record->field;

                        return $field ? sprintf('%d - %s', $field->field_number, $field->name_en) : '—';
                    }),
                Tables\Columns\TextColumn::make('question_code')
                    ->label('Code')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('question_en')
                    ->label('Question (EN)')
                    ->limit(80)
                    ->searchable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->before(static function (EvaluationQuestion $record): void {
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
                                if ($record instanceof EvaluationQuestion) {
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
            'index' => Pages\ListEvaluationQuestions::route('/'),
            'create' => Pages\CreateEvaluationQuestion::route('/create'),
            'edit' => Pages\EditEvaluationQuestion::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Evaluation Question';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Evaluation Questions';
    }
}
