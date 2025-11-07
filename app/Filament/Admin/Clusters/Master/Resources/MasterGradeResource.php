<?php

namespace App\Filament\Admin\Clusters\Master\Resources;

use App\Filament\Admin\Clusters\Master;
use App\Filament\Admin\Clusters\Master\Resources\MasterGradeResource\Pages;
use App\Models\MasterGrade;
use App\Models\MasterSubsection;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MasterGradeResource extends Resource
{
    protected static ?string $model = MasterGrade::class;

    protected static ?string $cluster = Master::class;

    protected static \UnitEnum|string|null $navigationGroup = 'Master';

    protected static ?string $navigationLabel = 'Grade';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 6;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Grade Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('grade_code')
                            ->label('Code')
                            ->required()
                            ->maxLength(32)
                            ->unique(ignoreRecord: true),
                        Forms\Components\Select::make('subsection_id')
                            ->label('Subsection')
                            ->relationship('subsection', 'name_en')
                            ->getOptionLabelFromRecordUsing(fn ($record) => trim(($record->subsection_code ?? '').' '.($record->name_en ?? '')) ?: $record->subsection_code)
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        Forms\Components\Select::make('status')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                            ])
                            ->default('active')
                            ->native(false),
                        Forms\Components\TextInput::make('order_no')
                            ->numeric()
                            ->minValue(0)
                            ->columnSpanFull(),
                    ]),
                Components\Section::make('Names')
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
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('grade_code')
                    ->label('Code')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name (EN)')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('subsection.subsection_code')
                    ->label('Subsection Code')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('subsection.name_en')
                    ->label('Subsection Name')
                    ->toggleable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('subsection.section.name_en')
                    ->label('Section')
                    ->toggleable()
                    ->wrap(),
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
                Tables\Filters\SelectFilter::make('subsection')
                    ->label('Subsection')
                    ->relationship('subsection', 'name_en')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('section')
                    ->label('Section')
                    ->options(fn () => MasterSubsection::query()
                        ->whereNotNull('section_id')
                        ->with('section')
                        ->get()
                        ->unique('section_id')
                        ->mapWithKeys(function ($subsection) {
                            $section = $subsection->section;

                            if (! $section) {
                                return [];
                            }

                            $label = trim(($section->section_code ?? '').' '.($section->name_en ?? '')) ?: $section->section_code;

                            return [$section->id => $label];
                        })
                        ->toArray())
                    ->query(function (Builder $query, array $data) {
                        $value = $data['value'] ?? null;

                        if ($value) {
                            $query->whereHas('subsection', fn (Builder $subQuery) => $subQuery->where('section_id', $value));
                        }
                    }),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete grade')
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
            'index' => Pages\ListMasterGrades::route('/'),
            'create' => Pages\CreateMasterGrade::route('/create'),
            'view' => Pages\ViewMasterGrade::route('/{record}'),
            'edit' => Pages\EditMasterGrade::route('/{record}/edit'),
        ];
    }
}
