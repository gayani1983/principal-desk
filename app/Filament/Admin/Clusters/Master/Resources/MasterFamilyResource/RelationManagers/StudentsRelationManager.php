<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterFamilyResource\RelationManagers;

use Filament\Actions;
use Filament\Components\Section;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class StudentsRelationManager extends RelationManager
{
    protected static string $relationship = 'students';

    protected static ?string $title = 'Students';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('Student Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('admission_no')
                            ->label('Admission No')
                            ->maxLength(64)
                            ->unique(ignoreRecord: true),
                        Forms\Components\Select::make('status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                            ])
                            ->default('active')
                            ->native(false),
                        Forms\Components\TextInput::make('first_name_en')
                            ->label('First Name (EN)')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('last_name_en')
                            ->label('Last Name (EN)')
                            ->maxLength(100),
                        Forms\Components\Select::make('gender')
                            ->options([
                                'male' => 'Male',
                                'female' => 'Female',
                                'other' => 'Other',
                            ])
                            ->native(false)
                            ->nullable(),
                        Forms\Components\DatePicker::make('dob')
                            ->label('Date of Birth')
                            ->native(false)
                            ->nullable(),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('admission_no')
                    ->label('Admission No')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('first_name_en')
                    ->label('First Name (EN)')
                    ->searchable(),
                Tables\Columns\TextColumn::make('last_name_en')
                    ->label('Last Name (EN)')
                    ->searchable(),
                Tables\Columns\TextColumn::make('gender')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'active' ? 'success' : 'gray')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ]),
            ])
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->recordActions([
                Actions\EditAction::make(),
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
}
