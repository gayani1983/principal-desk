<?php

namespace App\Filament\Admin\Clusters\ScienceLab\Resources;

use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabCategoryResource\Pages;
use App\Filament\Admin\Clusters\ScienceLab\ScienceLab;
use App\Models\ScienceLab\ScienceLabCategory;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ScienceLabCategoryResource extends Resource
{
    protected static ?string $model = ScienceLabCategory::class;

    protected static ?string $modelLabel = 'Lab Category';

    protected static ?string $pluralModelLabel = 'Lab Categories';

    protected static ?string $cluster = ScienceLab::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-tag';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Category Names')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name_en')
                            ->label('Name (EN)')
                            ->required()
                            ->maxLength(191)
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('name_ta_uni')
                            ->label('Name (TA Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_si_uni')
                            ->label('Name (SI Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_ta_ttf')
                            ->label('Name (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_si_ttf')
                            ->label('Name (SI TTF)')
                            ->maxLength(191),
                    ]),
                Components\Section::make('Descriptions')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('description_en')
                            ->label('Description (EN)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('description_ta_uni')
                            ->label('Description (TA Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('description_si_uni')
                            ->label('Description (SI Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('description_ta_ttf')
                            ->label('Description (TA TTF)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('description_si_ttf')
                            ->label('Description (SI TTF)')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('items_count')
                    ->counts('items')
                    ->label('Item Definitions')
                    ->sortable()
                    ->badge(),
                TextColumn::make('description_en')
                    ->label('Description (EN)')
                    ->toggleable()
                    ->limit(60),
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('name_en')
            ->filters([])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete lab category')
                    ->modalDescription('This will remove the category and detach associated item definitions.')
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
            'index' => Pages\ListScienceLabCategories::route('/'),
            'create' => Pages\CreateScienceLabCategory::route('/create'),
            'edit' => Pages\EditScienceLabCategory::route('/{record}/edit'),
        ];
    }
}
