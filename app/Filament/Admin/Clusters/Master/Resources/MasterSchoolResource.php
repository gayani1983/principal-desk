<?php

namespace App\Filament\Admin\Clusters\Master\Resources;

use App\Filament\Admin\Clusters\Master;
use App\Filament\Admin\Clusters\Master\Resources\MasterSchoolResource\Pages;
use App\Models\MasterSchool;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class MasterSchoolResource extends Resource
{
    protected static ?string $model = MasterSchool::class;

    protected static ?string $cluster = Master::class;

    protected static \UnitEnum|string|null $navigationGroup = 'Master';

    // Optional: text shown in the navigation (defaults to pluralized model name)
    protected static ?string $navigationLabel = 'School';

    // Optional: icon in the navigation (use a valid heroicon name or remove this line)
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-home';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('School Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('school_code')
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
                        Forms\Components\TextInput::make('name_en')
                            ->label('Name (EN)')
                            ->columnSpanFull()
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
                Components\Section::make('Contact')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('phone')
                            ->tel()
                            ->maxLength(64),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->maxLength(191),
                        Forms\Components\TextInput::make('website')
                            ->maxLength(191)
                            ->url(),
                    ]),
                Components\Section::make('Addresses')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('address_en')
                            ->label('Address (EN)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('address_ta')
                            ->label('Address (TA)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('address_si')
                            ->label('Address (SI)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('address_ta_ttf')
                            ->label('Address (TA TTF)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('address_si_ttf')
                            ->label('Address (SI TTF)')
                            ->columnSpanFull(),
                    ]),
                Components\Section::make('Branding')
                    ->schema([
                        Forms\Components\TextInput::make('logo_url')
                            ->label('Logo URL')
                            ->maxLength(191)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('school_code')
                    ->label('Code')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Phone')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->toggleable()
                    ->copyable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('website')
                    ->label('Website')
                    ->toggleable()
                    ->url(fn ($record) => $record->website ? (str_starts_with($record->website, 'http') ? $record->website : 'https://'.$record->website) : null, true),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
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
                Tables\Columns\TextColumn::make('deleted_at')
                    ->label('Deleted')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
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
                    ->modalHeading('Delete school')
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMasterSchools::route('/'),
            'create' => Pages\CreateMasterSchool::route('/create'),
            'view' => Pages\ViewMasterSchool::route('/{record}'),
            'edit' => Pages\EditMasterSchool::route('/{record}/edit'),
        ];
    }
}
