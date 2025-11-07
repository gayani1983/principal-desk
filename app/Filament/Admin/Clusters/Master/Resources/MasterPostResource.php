<?php

namespace App\Filament\Admin\Clusters\Master\Resources;

use App\Filament\Admin\Clusters\Master;
use App\Filament\Admin\Clusters\Master\Resources\MasterPostResource\Pages;
use App\Models\MasterPost;
use Filament\Actions;
use Filament\Components\Section;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MasterPostResource extends Resource
{
    protected static ?string $model = MasterPost::class;

    protected static ?string $cluster = Master::class;

    protected static \UnitEnum|string|null $navigationGroup = 'Master';

    protected static ?string $navigationLabel = 'Post';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-briefcase';

    protected static ?int $navigationSort = 8;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Post Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('post_code')
                            ->label('Code')
                            ->required()
                            ->maxLength(64)
                            ->unique(ignoreRecord: true),
                        Forms\Components\Select::make('category')
                            ->options([
                                'leadership' => 'Leadership',
                                'administrative' => 'Administrative',
                                'support' => 'Support',
                                'other' => 'Other',
                            ])
                            ->default('leadership')
                            ->native(false),
                        Forms\Components\TextInput::make('order_no')
                            ->label('Order')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(999)
                            ->nullable(),
                        Forms\Components\Select::make('status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                            ])
                            ->default('active')
                            ->native(false),
                    ]),
                Section::make('Names')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name_en')
                            ->label('Name (EN)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_ta')
                            ->label('Name (TA)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_si')
                            ->label('Name (SI)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_ta_ttf')
                            ->label('Name (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('name_si_ttf')
                            ->label('Name (SI TTF)')
                            ->maxLength(191),
                    ]),
                Section::make('Descriptions')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('description_en')
                            ->label('Description (EN)')
                            ->rows(3)
                            ->maxLength(500),
                        Forms\Components\Textarea::make('description_ta')
                            ->label('Description (TA)')
                            ->rows(3)
                            ->maxLength(500),
                        Forms\Components\Textarea::make('description_si')
                            ->label('Description (SI)')
                            ->rows(3)
                            ->maxLength(500),
                        Forms\Components\Textarea::make('description_ta_ttf')
                            ->label('Description (TA TTF)')
                            ->rows(3)
                            ->maxLength(500),
                        Forms\Components\Textarea::make('description_si_ttf')
                            ->label('Description (SI TTF)')
                            ->rows(3)
                            ->maxLength(500),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('post_code')
                    ->label('Code')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'leadership' => 'Leadership',
                        'administrative' => 'Administrative',
                        'support' => 'Support',
                        default => 'Other',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'leadership' => 'primary',
                        'administrative' => 'warning',
                        'support' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('order_no')
                    ->label('Order')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'active' ? 'success' : 'gray')
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Category')
                    ->options([
                        'leadership' => 'Leadership',
                        'administrative' => 'Administrative',
                        'support' => 'Support',
                        'other' => 'Other',
                    ]),
                SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ]),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete post')
                    ->modalDescription('This will soft-delete the record.')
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
            'index' => Pages\ListMasterPosts::route('/'),
            'create' => Pages\CreateMasterPost::route('/create'),
            'view' => Pages\ViewMasterPost::route('/{record}'),
            'edit' => Pages\EditMasterPost::route('/{record}/edit'),
        ];
    }
}
