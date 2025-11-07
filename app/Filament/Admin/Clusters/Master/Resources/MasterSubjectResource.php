<?php

namespace App\Filament\Admin\Clusters\Master\Resources;

use App\Filament\Admin\Clusters\Master;
use App\Filament\Admin\Clusters\Master\Resources\MasterSubjectResource\Pages;
use App\Models\MasterSubject;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class MasterSubjectResource extends Resource
{
    protected static ?string $model = MasterSubject::class;

    protected static ?string $cluster = Master::class;

    protected static \UnitEnum|string|null $navigationGroup = 'Master';

    protected static ?string $navigationLabel = 'Subject';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-book-open';

    protected static ?int $navigationSort = 11;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Subject Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('subject_code')
                            ->label('Code')
                            ->required()
                            ->maxLength(64)
                            ->unique(ignoreRecord: true),
                        Forms\Components\Select::make('subject_type')
                            ->label('Type')
                            ->options([
                                'core' => 'Core',
                                'elective' => 'Elective',
                                'optional' => 'Optional',
                                'other' => 'Other',
                            ])
                            ->default('core')
                            ->native(false),
                        Forms\Components\Select::make('status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                            ])
                            ->default('active')
                            ->native(false),
                    ]),
                Components\Section::make('Names (Long)')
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
                Components\Section::make('Names (Short)')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('short_name_en')
                            ->label('Short (EN)')
                            ->maxLength(64),
                        Forms\Components\TextInput::make('short_name_ta')
                            ->label('Short (TA)')
                            ->maxLength(64),
                        Forms\Components\TextInput::make('short_name_si')
                            ->label('Short (SI)')
                            ->maxLength(64),
                        Forms\Components\TextInput::make('short_name_ta_ttf')
                            ->label('Short (TA TTF)')
                            ->maxLength(64),
                        Forms\Components\TextInput::make('short_name_si_ttf')
                            ->label('Short (SI TTF)')
                            ->maxLength(64),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('subject_code')
                    ->label('Code')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('short_name_en')
                    ->label('Short (EN)')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('subject_type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'core' => 'success',
                        'elective' => 'warning',
                        'optional' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'active' ? 'success' : 'gray')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('subject_type')
                    ->options([
                        'core' => 'Core',
                        'elective' => 'Elective',
                        'optional' => 'Optional',
                        'other' => 'Other',
                    ]),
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
                    ->modalHeading('Delete subject')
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
            'index' => Pages\ListMasterSubjects::route('/'),
            'create' => Pages\CreateMasterSubject::route('/create'),
            'view' => Pages\ViewMasterSubject::route('/{record}'),
            'edit' => Pages\EditMasterSubject::route('/{record}/edit'),
        ];
    }
}
