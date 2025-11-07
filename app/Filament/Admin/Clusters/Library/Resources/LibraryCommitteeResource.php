<?php

namespace App\Filament\Admin\Clusters\Library\Resources;

use App\Filament\Admin\Clusters\Library\Library;
use App\Filament\Admin\Clusters\Library\Resources\LibraryCommitteeResource\Pages;
use App\Models\Library\LibraryCommittee;
use App\Models\MasterStudent;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Arr;

class LibraryCommitteeResource extends Resource
{
    protected static ?string $model = LibraryCommittee::class;

    protected static ?string $modelLabel = 'Committee Member';

    protected static ?string $pluralModelLabel = 'Committee Members';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-users';

    protected static ?string $cluster = Library::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Committee Assignment')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('student_id')
                            ->label('Student')
                            ->searchable()
                            ->required()
                            ->getSearchResultsUsing(fn (string $search): array => MasterStudent::query()
                                ->where(function ($query) use ($search): void {
                                    $query
                                        ->where('admission_no', 'like', "%{$search}%")
                                        ->orWhere('first_name_en', 'like', "%{$search}%")
                                        ->orWhere('last_name_en', 'like', "%{$search}%");
                                })
                                ->limit(50)
                                ->get()
                                ->mapWithKeys(fn (MasterStudent $student): array => [
                                    (string) $student->getKey() => trim(Arr::join([
                                        $student->admission_no,
                                        $student->first_name_en,
                                        $student->last_name_en,
                                    ], ' ')),
                                ])
                                ->toArray())
                            ->getOptionLabelUsing(function ($value) {
                                if (blank($value)) {
                                    return null;
                                }

                                $student = MasterStudent::find($value);

                                return $student
                                    ? trim(Arr::join([
                                        $student->admission_no,
                                        $student->first_name_en,
                                        $student->last_name_en,
                                    ], ' '))
                                    : null;
                            }),
                        Forms\Components\Select::make('academic_year_id')
                            ->label('Academic Year')
                            ->relationship('academicYear', 'name_en')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\TextInput::make('role_en')
                            ->label('Role (EN)')
                            ->required()
                            ->maxLength(191),
                        Forms\Components\TextInput::make('role_ta_uni')
                            ->label('Role (TA Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('role_si_uni')
                            ->label('Role (SI Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('role_ta_ttf')
                            ->label('Role (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('role_si_ttf')
                            ->label('Role (SI TTF)')
                            ->maxLength(191),
                    ]),
                Components\Section::make('Notes')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('notes_en')
                            ->label('Notes (EN)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_ta_uni')
                            ->label('Notes (TA Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_si_uni')
                            ->label('Notes (SI Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_ta_ttf')
                            ->label('Notes (TA TTF)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_si_ttf')
                            ->label('Notes (SI TTF)')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('academicYear.name_en')
                    ->label('Academic Year')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('student.admission_no')
                    ->label('Admission #')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('student.first_name_en')
                    ->label('First Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('student.last_name_en')
                    ->label('Last Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('role_en')
                    ->label('Role (EN)')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('academic_year_id', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('academic_year_id')
                    ->relationship('academicYear', 'name_en')
                    ->label('Academic Year'),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete committee member')
                    ->modalDescription('This will remove the student from the library committee for the selected academic year.')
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
            'index' => Pages\ListLibraryCommittees::route('/'),
            'create' => Pages\CreateLibraryCommittee::route('/create'),
            'edit' => Pages\EditLibraryCommittee::route('/{record}/edit'),
        ];
    }
}
