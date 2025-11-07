<?php

namespace App\Filament\Admin\Clusters\Projects\Resources\ProjectResource\RelationManagers;

use Filament\Actions;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class ReportsRelationManager extends RelationManager
{
    protected static string $relationship = 'reports';

    protected static ?string $title = 'Progress Reports';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Report Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\DatePicker::make('report_date')
                            ->label('Report Date')
                            ->required(),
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
                Components\Section::make('Narrative')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('body_en')
                            ->label('Body (EN)')
                            ->rows(4),
                        Forms\Components\Textarea::make('body_ta_uni')
                            ->label('Body (TA)')
                            ->rows(4),
                        Forms\Components\Textarea::make('body_si_uni')
                            ->label('Body (SI)')
                            ->rows(4),
                        Forms\Components\Textarea::make('body_ta_ttf')
                            ->label('Body (TA TTF)')
                            ->rows(4),
                        Forms\Components\Textarea::make('body_si_ttf')
                            ->label('Body (SI TTF)')
                            ->rows(4),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('report_date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                TextColumn::make('title_en')
                    ->label('Title (EN)')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Filter::make('recent')
                    ->label('Last 30 Days')
                    ->query(fn ($query) => $query->whereDate('report_date', '>=', now()->subDays(30))),
                TrashedFilter::make(),
            ])
            ->headerActions([
                Actions\CreateAction::make()
                    ->mutateFormDataBeforeCreate(function (array $data): array {
                        $userId = Auth::id();
                        $data['created_by'] = $userId;
                        $data['updated_by'] = $userId;

                        return $data;
                    }),
            ])
            ->recordActions([
                Actions\EditAction::make()
                    ->mutateFormDataBeforeSave(function (array $data): array {
                        $data['updated_by'] = Auth::id();

                        return $data;
                    }),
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
}
