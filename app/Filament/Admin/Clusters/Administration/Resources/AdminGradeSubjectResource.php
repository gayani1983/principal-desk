<?php

namespace App\Filament\Admin\Clusters\Administration\Resources;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminGradeSubjectResource\Pages;
use App\Models\Admin\AdminGradeSubject;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class AdminGradeSubjectResource extends Resource
{
    protected static ?string $model = AdminGradeSubject::class;

    protected static ?string $cluster = Administration::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Grade Subjects';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Mapping Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('academic_year_id')
                            ->label('Academic Year')
                            ->relationship('academicYear', 'name_en')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('grade_id')
                            ->label('Grade')
                            ->relationship('grade', 'name_en')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\Select::make('subject_id')
                            ->label('Subject')
                            ->relationship('subject', 'name_en')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->unique(
                                ignoreRecord: true,
                                modifyRuleUsing: static fn (Unique $rule, callable $get) => $rule
                                    ->where('grade_id', $get('grade_id'))
                                    ->where('academic_year_id', $get('academic_year_id'))
                            ),
                        Forms\Components\ToggleButtons::make('is_compulsory')
                            ->label('Compulsory')
                            ->boolean()
                            ->grouped()
                            ->default(true)
                            ->nullable(false),
                        Forms\Components\TextInput::make('stream_label')
                            ->label('Stream Label')
                            ->maxLength(100)
                            ->placeholder('e.g. Science Stream')
                            ->columnSpanFull(),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                            ])
                            ->default('active')
                            ->native(false),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('academicYear.name_en')
                    ->label('Year')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('grade.name_en')
                    ->label('Grade')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('subject.name_en')
                    ->label('Subject')
                    ->sortable()
                    ->searchable()
                    ->wrap(),
                Tables\Columns\IconColumn::make('is_compulsory')
                    ->label('Compulsory')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('stream_label')
                    ->label('Stream')
                    ->toggleable()
                    ->wrap(),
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
                Tables\Filters\SelectFilter::make('academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'name_en')
                    ->searchable(),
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
                    ->modalHeading('Delete grade subject mapping')
                    ->modalDescription('This will soft-delete the mapping.')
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
            'index' => Pages\ListAdminGradeSubjects::route('/'),
            'create' => Pages\CreateAdminGradeSubject::route('/create'),
            'view' => Pages\ViewAdminGradeSubject::route('/{record}'),
            'edit' => Pages\EditAdminGradeSubject::route('/{record}/edit'),
        ];
    }
}
