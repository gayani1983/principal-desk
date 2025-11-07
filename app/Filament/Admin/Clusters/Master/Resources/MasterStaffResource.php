<?php

namespace App\Filament\Admin\Clusters\Master\Resources;

use App\Filament\Admin\Clusters\Master;
use App\Filament\Admin\Clusters\Master\Resources\MasterStaffResource\Pages;
use App\Models\MasterStaff;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MasterStaffResource extends Resource
{
    // Model (required)
    protected static ?string $model = MasterStaff::class;

    protected static ?string $cluster = Master::class;

    // Put this resource under the "Master" group in the sidebar
    protected static \UnitEnum|string|null $navigationGroup = 'Master';

    // Optional: text shown in the navigation
    protected static ?string $navigationLabel = 'Staff';

    // Optional: icon in the navigation
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-user-group';

    // Optional: order among other items in the same group
    protected static ?int $navigationSort = 7;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Identity')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('emp_no')
                            ->label('Employee No.')
                            ->maxLength(64)
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('nic_no')
                            ->label('NIC')
                            ->maxLength(32)
                            ->unique(ignoreRecord: true),
                        Forms\Components\Select::make('status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                            ])
                            ->default('active')
                            ->native(false),
                        Forms\Components\Select::make('gender')
                            ->options([
                                'male' => 'Male',
                                'female' => 'Female',
                                'other' => 'Other',
                            ])
                            ->native(false)
                            ->placeholder('Select gender'),
                        Forms\Components\DatePicker::make('dob')
                            ->label('Date of Birth')
                            ->native(false)
                            ->maxDate(now()),
                        Forms\Components\Select::make('appointed_subject_id')
                            ->label('Appointed Subject')
                            ->relationship('subject', 'name_en')
                            ->searchable()
                            ->preload()
                            ->reactive(),
                        Forms\Components\TextInput::make('type_of_appointment')
                            ->maxLength(191)
                            ->columnSpanFull(),
                    ]),
                Components\Section::make('Names')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('first_name_en')->label('First (EN)')->maxLength(100),
                        Forms\Components\TextInput::make('last_name_en')->label('Last (EN)')->maxLength(100),
                        Forms\Components\TextInput::make('first_name_ta')->label('First (TA)')->maxLength(100),
                        Forms\Components\TextInput::make('last_name_ta')->label('Last (TA)')->maxLength(100),
                        Forms\Components\TextInput::make('first_name_si')->label('First (SI)')->maxLength(100),
                        Forms\Components\TextInput::make('last_name_si')->label('Last (SI)')->maxLength(100),
                        Forms\Components\TextInput::make('first_name_ta_ttf')->label('First (TA TTF)')->maxLength(100),
                        Forms\Components\TextInput::make('last_name_ta_ttf')->label('Last (TA TTF)')->maxLength(100),
                        Forms\Components\TextInput::make('first_name_si_ttf')->label('First (SI TTF)')->maxLength(100),
                        Forms\Components\TextInput::make('last_name_si_ttf')->label('Last (SI TTF)')->maxLength(100),
                    ]),
                Components\Section::make('Contact')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->maxLength(191),
                        Forms\Components\TextInput::make('phone')
                            ->maxLength(64),
                    ]),
                Components\Section::make('Profile')
                    ->columns(1)
                    ->schema([
                        Forms\Components\FileUpload::make('photo_url')
                            ->label('Staff Photo')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                null,
                                '1:1',
                                '4:3',
                                '3:4',
                                '16:9',
                            ])
                            ->imagePreviewHeight('250')
                            ->maxSize(5120)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/webp'])
                            ->directory('staff-photos')
                            ->visibility('public')
                            ->downloadable()
                            ->openable()
                            ->columnSpanFull()
                            ->helperText('Upload a photo (max 5MB). You can crop and edit the image before uploading.'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('emp_no')
                    ->label('Employee No.')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nic_no')
                    ->label('NIC')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Name')
                    ->state(fn (MasterStaff $record) => trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? '')))
                    ->searchable(query: fn (Builder $query, string $search): Builder => $query
                        ->where('first_name_en', 'like', '%'.$search.'%')
                        ->orWhere('last_name_en', 'like', '%'.$search.'%')
                    ),
                Tables\Columns\TextColumn::make('subject.name_en')
                    ->label('Subject')
                    ->toggleable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->toggleable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Phone')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('gender')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'male' => 'info',
                        'female' => 'pink',
                        'other' => 'gray',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('dob')
                    ->label('DOB')
                    ->date()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('type_of_appointment')
                    ->label('Appointment')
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
                Tables\Filters\SelectFilter::make('gender')
                    ->options([
                        'male' => 'Male',
                        'female' => 'Female',
                        'other' => 'Other',
                    ]),
                Tables\Filters\SelectFilter::make('appointed_subject_id')
                    ->label('Subject')
                    ->relationship('subject', 'name_en'),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete staff')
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
            'index' => Pages\ListMasterStaff::route('/'),
            'create' => Pages\CreateMasterStaff::route('/create'),
            'view' => Pages\ViewMasterStaff::route('/{record}'),
            'edit' => Pages\EditMasterStaff::route('/{record}/edit'),
        ];
    }
}
