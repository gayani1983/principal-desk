<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources;

use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationCriterionResource\Pages;
use App\Filament\Admin\Clusters\Seqi\Seqi as SeqiCluster;
use App\Models\Seqi\EvaluationCriterion;
use App\Models\Seqi\EvaluationRequirement;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class EvaluationCriterionResource extends Resource
{
    protected static ?string $model = EvaluationCriterion::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-square-3-stack-3d';

    public static function getCluster(): ?string
    {
        return SeqiCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Criteria';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Parent Requirement')
                ->columns(1)
                ->schema([
                    Forms\Components\Select::make('evaluation_requirement_id')
                        ->label('Evaluation Requirement')
                        ->relationship('requirement', 'description_en')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->getOptionLabelFromRecordUsing(static function (EvaluationRequirement $record): string {
                            $standard = $record->standard;
                            $field = $standard?->field;
                            $fieldInfo = $field ? sprintf('%d - %s', $field->field_number, $field->name_en) : 'Field —';
                            $standardInfo = $standard ? Str::of((string) $standard->description_en)->limit(40) : 'Standard —';
                            $requirementInfo = Str::of((string) $record->description_en)->limit(60);

                            return $fieldInfo.' | '.$standardInfo.' | '.$requirementInfo;
                        }),
                ]),
            Components\Section::make('Criterion Details')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('criterion_code')
                        ->label('Criterion Code')
                        ->required()
                        ->maxLength(32)
                        ->unique(ignoreRecord: true),
                    Forms\Components\TextInput::make('name_en')
                        ->label('Name (EN)')
                        ->required()
                        ->maxLength(191),
                    Forms\Components\TextInput::make('name_si')
                        ->label('Name (SI)')
                        ->maxLength(191),
                    Forms\Components\TextInput::make('name_ta')
                        ->label('Name (TA)')
                        ->maxLength(191),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('requirement.standard.field.field_number')
                    ->label('Field #')
                    ->sortable()
                    ->formatStateUsing(static function ($state, EvaluationCriterion $record): string {
                        $field = $record->requirement?->standard?->field;

                        return $field ? sprintf('%d - %s', $field->field_number, $field->name_en) : '—';
                    }),
                Tables\Columns\TextColumn::make('criterion_code')
                    ->label('Code')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->before(static function (EvaluationCriterion $record): void {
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
                                if ($record instanceof EvaluationCriterion) {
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
            'index' => Pages\ListEvaluationCriteria::route('/'),
            'create' => Pages\CreateEvaluationCriterion::route('/create'),
            'edit' => Pages\EditEvaluationCriterion::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Evaluation Criterion';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Evaluation Criteria';
    }
}
