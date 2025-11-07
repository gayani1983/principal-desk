<?php

namespace App\Filament\Admin\Clusters\Inventory\Resources;

use App\Filament\Admin\Clusters\Inventory\Inventory as InventoryCluster;
use App\Filament\Admin\Clusters\Inventory\Resources\InventoryItemCategoryResource\Pages;
use App\Models\Inventory\InventoryItemCategory;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class InventoryItemCategoryResource extends Resource
{
    protected static ?string $model = InventoryItemCategory::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-squares-2x2';

    public static function getCluster(): ?string
    {
        return InventoryCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Item Categories';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Category Details')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('category_code')
                        ->label('Category Code')
                        ->required()
                        ->maxLength(50)
                        ->unique(
                            table: 'inventory_item_categories',
                            column: 'category_code',
                            ignorable: fn (?InventoryItemCategory $record) => $record
                        ),
                    Forms\Components\TextInput::make('name_en')
                        ->label('Name (English)')
                        ->required()
                        ->maxLength(191),
                    Forms\Components\TextInput::make('name_ta_uni')
                        ->label('Name (Tamil - Unicode)')
                        ->maxLength(191)
                        ->nullable(),
                    Forms\Components\TextInput::make('name_si_uni')
                        ->label('Name (Sinhala - Unicode)')
                        ->maxLength(191)
                        ->nullable(),
                    Forms\Components\TextInput::make('name_ta_ttf')
                        ->label('Name (Tamil - TTF)')
                        ->maxLength(191)
                        ->nullable(),
                    Forms\Components\TextInput::make('name_si_ttf')
                        ->label('Name (Sinhala - TTF)')
                        ->maxLength(191)
                        ->nullable(),
                ]),
            Components\Section::make('Descriptions')
                ->schema([
                    Forms\Components\Textarea::make('description_en')
                        ->label('Description (English)')
                        ->nullable()
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('description_ta_uni')
                        ->label('Description (Tamil - Unicode)')
                        ->nullable()
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('description_si_uni')
                        ->label('Description (Sinhala - Unicode)')
                        ->nullable()
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('description_ta_ttf')
                        ->label('Description (Tamil - TTF)')
                        ->nullable()
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('description_si_ttf')
                        ->label('Description (Sinhala - TTF)')
                        ->nullable()
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('category_code')
                    ->label('Code')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('description_en')
                    ->label('Description')
                    ->limit(50)
                    ->tooltip(fn (?string $state): ?string => $state),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('category_code')
            ->filters([
                Tables\Filters\TrashedFilter::make(),
            ])
            ->recordActions([
                Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('category_code')
                            ->label('Category Code'),
                        InfolistComponents\TextEntry::make('name_en')
                            ->label('Name (English)'),
                        InfolistComponents\TextEntry::make('description_en')
                            ->label('Description (English)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('name_ta_uni')
                            ->label('Name (Tamil - Unicode)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('name_si_uni')
                            ->label('Name (Sinhala - Unicode)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('name_ta_ttf')
                            ->label('Name (Tamil - TTF)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('name_si_ttf')
                            ->label('Name (Sinhala - TTF)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('description_ta_uni')
                            ->label('Description (Tamil - Unicode)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('description_si_uni')
                            ->label('Description (Sinhala - Unicode)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('description_ta_ttf')
                            ->label('Description (Tamil - TTF)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('description_si_ttf')
                            ->label('Description (Sinhala - TTF)')
                            ->columnSpanFull(),
                    ]),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (InventoryItemCategory $record): void {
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
                                if ($record instanceof InventoryItemCategory) {
                                    $record->deleted_by = Auth::id();
                                    $record->saveQuietly();
                                }
                            }
                        }),
                    Actions\ForceDeleteBulkAction::make(),
                    Actions\RestoreBulkAction::make(),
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
            'index' => Pages\ListInventoryItemCategories::route('/'),
            'create' => Pages\CreateInventoryItemCategory::route('/create'),
            'edit' => Pages\EditInventoryItemCategory::route('/{record}/edit'),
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
