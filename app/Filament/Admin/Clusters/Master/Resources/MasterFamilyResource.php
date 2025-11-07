<?php

namespace App\Filament\Admin\Clusters\Master\Resources;

use App\Filament\Admin\Clusters\Master;
use App\Filament\Admin\Clusters\Master\Resources\MasterFamilyResource\Pages;
use App\Filament\Admin\Clusters\Master\Resources\MasterFamilyResource\RelationManagers\StudentsRelationManager;
use App\Models\MasterFamily;
use Filament\Actions;
use Filament\Components\Section;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MasterFamilyResource extends Resource
{
    protected static ?string $model = MasterFamily::class;

    protected static ?string $cluster = Master::class;

    protected static \UnitEnum|string|null $navigationGroup = 'Master';

    protected static ?string $navigationLabel = 'Family';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-home-modern';

    protected static ?int $navigationSort = 13;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Family Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('family_code')
                            ->label('Code')
                            ->required()
                            ->maxLength(64)
                            ->unique(ignoreRecord: true),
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
                        Forms\Components\TextInput::make('family_name_en')
                            ->label('Family Name (EN)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('family_name_ta')
                            ->label('Family Name (TA)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('family_name_si')
                            ->label('Family Name (SI)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('family_name_ta_ttf')
                            ->label('Family Name (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('family_name_si_ttf')
                            ->label('Family Name (SI TTF)')
                            ->maxLength(191),
                    ]),
                Section::make('Primary Contact')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('contact_name_en')
                            ->label('Contact Name (EN)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('contact_name_ta')
                            ->label('Contact Name (TA)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('contact_name_si')
                            ->label('Contact Name (SI)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('contact_name_ta_ttf')
                            ->label('Contact Name (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('contact_name_si_ttf')
                            ->label('Contact Name (SI TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('contact_phone')
                            ->label('Phone')
                            ->maxLength(64),
                        Forms\Components\TextInput::make('contact_email')
                            ->label('Email')
                            ->email()
                            ->maxLength(191),
                    ]),
                Section::make('Addresses')
                    ->schema([
                        Forms\Components\Textarea::make('address_en')
                            ->label('Address (EN)')
                            ->rows(2),
                        Forms\Components\Textarea::make('address_ta')
                            ->label('Address (TA)')
                            ->rows(2),
                        Forms\Components\Textarea::make('address_si')
                            ->label('Address (SI)')
                            ->rows(2),
                        Forms\Components\Textarea::make('address_ta_ttf')
                            ->label('Address (TA TTF)')
                            ->rows(2),
                        Forms\Components\Textarea::make('address_si_ttf')
                            ->label('Address (SI TTF)')
                            ->rows(2),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('family_code')
                    ->label('Code')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('family_name_en')
                    ->label('Family (EN)')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('contact_name_en')
                    ->label('Primary Contact')
                    ->wrap(),
                Tables\Columns\TextColumn::make('contact_phone')
                    ->label('Phone')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'active' ? 'success' : 'gray')
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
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
                    ->modalHeading('Delete family')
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
        return [
            StudentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMasterFamilies::route('/'),
            'create' => Pages\CreateMasterFamily::route('/create'),
            'view' => Pages\ViewMasterFamily::route('/{record}'),
            'edit' => Pages\EditMasterFamily::route('/{record}/edit'),
        ];
    }
}
