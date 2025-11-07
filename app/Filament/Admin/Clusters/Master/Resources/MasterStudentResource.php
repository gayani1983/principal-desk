<?php

namespace App\Filament\Admin\Clusters\Master\Resources;

use App\Filament\Admin\Clusters\Master;
use App\Filament\Admin\Clusters\Master\Resources\MasterStudentResource\Pages;
use App\Filament\Admin\Clusters\Master\Resources\MasterStudentResource\RelationManagers\StudentAchievementRelationManager;
use App\Filament\Admin\Clusters\Master\Resources\MasterStudentResource\RelationManagers\StudentHealthCheckRelationManager;
use App\Filament\Admin\Clusters\Master\Resources\MasterStudentResource\RelationManagers\StudentMedicalProfileRelationManager;
use App\Filament\Admin\Clusters\Master\Resources\MasterStudentResource\RelationManagers\StudentProjectRelationManager;
use App\Filament\Admin\Clusters\Master\Resources\MasterStudentResource\RelationManagers\StudentTransferHistoryRelationManager;
use App\Filament\Admin\Clusters\Master\Resources\MasterStudentResource\RelationManagers\StudentVaccinationRelationManager;
use App\Models\MasterStudent;
use Filament\Actions;
use Filament\Components\Section;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MasterStudentResource extends Resource
{
    protected static ?string $model = MasterStudent::class;

    protected static ?string $cluster = Master::class;

    protected static \UnitEnum|string|null $navigationGroup = 'Master';

    protected static ?string $navigationLabel = 'Student';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?int $navigationSort = 12;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Student Details')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('admission_no')
                            ->label('Admission No')
                            ->maxLength(64)
                            ->unique(ignoreRecord: true)
                            ->columnSpan(1),
                        Forms\Components\TextInput::make('nic_no')
                            ->label('NIC No')
                            ->maxLength(32)
                            ->unique(ignoreRecord: true)
                            ->columnSpan(1)
                            ->nullable(),
                        Forms\Components\Select::make('family_id')
                            ->label('Family')
                            ->relationship('family', 'family_name_en')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->columnSpan(1),
                        Forms\Components\Select::make('gender')
                            ->options([
                                'male' => 'Male',
                                'female' => 'Female',
                                'other' => 'Other',
                            ])
                            ->native(false)
                            ->columnSpan(1)
                            ->nullable(),
                        Forms\Components\DatePicker::make('dob')
                            ->label('Date of Birth')
                            ->native(false)
                            ->columnSpan(1)
                            ->nullable(),
                        Forms\Components\Select::make('status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                            ])
                            ->default('active')
                            ->native(false)
                            ->columnSpan(1),
                    ]),
                Section::make('Names')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('first_name_en')
                            ->label('First Name (EN)')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('first_name_ta')
                            ->label('First Name (TA)')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('first_name_si')
                            ->label('First Name (SI)')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('first_name_ta_ttf')
                            ->label('First Name (TA TTF)')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('first_name_si_ttf')
                            ->label('First Name (SI TTF)')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('last_name_en')
                            ->label('Last Name (EN)')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('last_name_ta')
                            ->label('Last Name (TA)')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('last_name_si')
                            ->label('Last Name (SI)')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('last_name_ta_ttf')
                            ->label('Last Name (TA TTF)')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('last_name_si_ttf')
                            ->label('Last Name (SI TTF)')
                            ->maxLength(100),
                    ]),
                Section::make('Contact')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(191),
                        Forms\Components\TextInput::make('phone')
                            ->label('Phone')
                            ->maxLength(64),
                        Forms\Components\TextInput::make('photo_url')
                            ->label('Photo URL')
                            ->maxLength(191)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('admission_no')
                    ->label('Admission No')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Name (EN)')
                    ->state(fn ($record) => trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? '')))
                    ->searchable(['first_name_en', 'last_name_en'])
                    ->wrap(),
                Tables\Columns\TextColumn::make('family.family_name_en')
                    ->label('Family')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('gender')
                    ->sortable(),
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
                SelectFilter::make('gender')
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                        'other' => 'Other',
                    ]),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete student')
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
            StudentAchievementRelationManager::class,
            StudentProjectRelationManager::class,
            StudentMedicalProfileRelationManager::class,
            StudentVaccinationRelationManager::class,
            StudentTransferHistoryRelationManager::class,
            StudentHealthCheckRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMasterStudents::route('/'),
            'create' => Pages\CreateMasterStudent::route('/create'),
            'view' => Pages\ViewMasterStudent::route('/{record}'),
            'edit' => Pages\EditMasterStudent::route('/{record}/edit'),
        ];
    }
}
