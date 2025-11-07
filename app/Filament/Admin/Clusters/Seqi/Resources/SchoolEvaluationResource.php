<?php

namespace App\Filament\Admin\Clusters\Seqi\Resources;

use App\Filament\Admin\Clusters\Seqi\Resources\SchoolEvaluationResource\Pages;
use App\Filament\Admin\Clusters\Seqi\Seqi as SeqiCluster;
use App\Models\Seqi\SchoolEvaluation;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class SchoolEvaluationResource extends Resource
{
    protected static ?string $model = SchoolEvaluation::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-clipboard-document';

    public static function getCluster(): ?string
    {
        return SeqiCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'School Evaluations';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Evaluation Details')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('year')
                        ->label('Year')
                        ->numeric()
                        ->minValue(2000)
                        ->maxValue((int) date('Y') + 5)
                        ->required(),
                    Forms\Components\Select::make('evaluation_type')
                        ->label('Type')
                        ->options([
                            SchoolEvaluation::TYPE_INTERNAL => 'Internal',
                            SchoolEvaluation::TYPE_EXTERNAL => 'External',
                        ])
                        ->required(),
                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            SchoolEvaluation::STATUS_IN_PROGRESS => 'In Progress',
                            SchoolEvaluation::STATUS_COMPLETED => 'Completed',
                            SchoolEvaluation::STATUS_APPROVED => 'Approved',
                        ])
                        ->required(),
                    Forms\Components\TextInput::make('final_seqi_score')
                        ->label('Final SEQI Score')
                        ->numeric()
                        ->step('0.01')
                        ->minValue(0)
                        ->maxValue(100)
                        ->helperText('Calculated percentage from indicators (0 - 100).'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('year')
                    ->label('Year')
                    ->sortable(),
                Tables\Columns\TextColumn::make('evaluation_type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(static function (string $state): string {
                        return match ($state) {
                            SchoolEvaluation::TYPE_EXTERNAL => 'External',
                            default => 'Internal',
                        };
                    })
                    ->color(static function (string $state): string {
                        return $state === SchoolEvaluation::TYPE_EXTERNAL ? 'info' : 'primary';
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(static function (string $state): string {
                        return match ($state) {
                            SchoolEvaluation::STATUS_COMPLETED => 'Completed',
                            SchoolEvaluation::STATUS_APPROVED => 'Approved',
                            default => 'In Progress',
                        };
                    })
                    ->color(static function (string $state): string {
                        return match ($state) {
                            SchoolEvaluation::STATUS_COMPLETED => 'warning',
                            SchoolEvaluation::STATUS_APPROVED => 'success',
                            default => 'gray',
                        };
                    }),
                Tables\Columns\TextColumn::make('final_seqi_score')
                    ->label('Final SEQI')
                    ->numeric(decimalPlaces: 2)
                    ->suffix('%')
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('evaluation_type')
                    ->label('Type')
                    ->options([
                        SchoolEvaluation::TYPE_INTERNAL => 'Internal',
                        SchoolEvaluation::TYPE_EXTERNAL => 'External',
                    ]),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        SchoolEvaluation::STATUS_IN_PROGRESS => 'In Progress',
                        SchoolEvaluation::STATUS_COMPLETED => 'Completed',
                        SchoolEvaluation::STATUS_APPROVED => 'Approved',
                    ]),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->before(static function (SchoolEvaluation $record): void {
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
                                if ($record instanceof SchoolEvaluation) {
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
            'index' => Pages\ListSchoolEvaluations::route('/'),
            'create' => Pages\CreateSchoolEvaluation::route('/create'),
            'edit' => Pages\EditSchoolEvaluation::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'School Evaluation';
    }

    public static function getPluralModelLabel(): string
    {
        return 'School Evaluations';
    }
}
