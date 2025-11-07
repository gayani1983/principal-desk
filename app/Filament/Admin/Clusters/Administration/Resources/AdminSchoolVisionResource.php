<?php

namespace App\Filament\Admin\Clusters\Administration\Resources;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminSchoolVisionResource\Pages;
use App\Models\Admin\AdminSchoolVision;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class AdminSchoolVisionResource extends Resource
{
    protected static ?string $model = AdminSchoolVision::class;

    protected static ?string $cluster = Administration::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-light-bulb';

    protected static ?string $navigationLabel = 'School Visions';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Context')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('school_id')
                            ->label('School')
                            ->relationship('school', 'name_en')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->unique(
                                ignoreRecord: true,
                                modifyRuleUsing: static fn (Unique $rule, callable $get) => $rule->where('academic_year_id', $get('academic_year_id'))
                            ),
                        Forms\Components\Select::make('academic_year_id')
                            ->label('Academic Year')
                            ->relationship('academicYear', 'name_en')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Forms\Components\TextInput::make('logo_url')
                            ->label('Logo URL')
                            ->url()
                            ->maxLength(500)
                            ->columnSpanFull()
                            ->nullable(),
                    ]),
                Components\Section::make('Vision')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('vision_en')
                            ->label('Vision (English)')
                            ->rows(4)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('vision_ta')
                            ->label('Vision (Tamil)')
                            ->rows(4),
                        Forms\Components\Textarea::make('vision_ta_ttf')
                            ->label('Vision (Tamil Unicode)')
                            ->rows(3),
                        Forms\Components\Textarea::make('vision_si')
                            ->label('Vision (Sinhala)')
                            ->rows(4),
                        Forms\Components\Textarea::make('vision_si_ttf')
                            ->label('Vision (Sinhala Unicode)')
                            ->rows(3),
                    ]),
                Components\Section::make('Mission')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('mission_en')
                            ->label('Mission (English)')
                            ->rows(4)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('mission_ta')
                            ->label('Mission (Tamil)')
                            ->rows(4),
                        Forms\Components\Textarea::make('mission_ta_ttf')
                            ->label('Mission (Tamil Unicode)')
                            ->rows(3),
                        Forms\Components\Textarea::make('mission_si')
                            ->label('Mission (Sinhala)')
                            ->rows(4),
                        Forms\Components\Textarea::make('mission_si_ttf')
                            ->label('Mission (Sinhala Unicode)')
                            ->rows(3),
                    ]),
                Components\Section::make('Motto')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('motto_en')
                            ->label('Motto (English)')
                            ->rows(3),
                        Forms\Components\Textarea::make('motto_ta')
                            ->label('Motto (Tamil)')
                            ->rows(3),
                        Forms\Components\Textarea::make('motto_ta_ttf')
                            ->label('Motto (Tamil Unicode)')
                            ->rows(3),
                        Forms\Components\Textarea::make('motto_si')
                            ->label('Motto (Sinhala)')
                            ->rows(3),
                        Forms\Components\Textarea::make('motto_si_ttf')
                            ->label('Motto (Sinhala Unicode)')
                            ->rows(3),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('school.name_en')
                    ->label('School')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('academicYear.name_en')
                    ->label('Academic Year')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('motto_en')
                    ->label('Motto')
                    ->limit(50)
                    ->wrap()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('school_id')
                    ->label('School')
                    ->relationship('school', 'name_en')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('academic_year_id')
                    ->label('Academic Year')
                    ->relationship('academicYear', 'name_en')
                    ->searchable(),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete school vision')
                    ->modalDescription('This will remove the vision and mission statement for the selected year.')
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
            'index' => Pages\ListAdminSchoolVisions::route('/'),
            'create' => Pages\CreateAdminSchoolVision::route('/create'),
            'view' => Pages\ViewAdminSchoolVision::route('/{record}'),
            'edit' => Pages\EditAdminSchoolVision::route('/{record}/edit'),
        ];
    }
}
