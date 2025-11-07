<?php

namespace App\Filament\Admin\Clusters\Library\Resources;

use App\Filament\Admin\Clusters\Library\Library;
use App\Filament\Admin\Clusters\Library\Resources\LibraryStaffAssignmentResource\Pages;
use App\Models\Library\LibraryStaffAssignment;
use App\Models\MasterStaff;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Arr;

class LibraryStaffAssignmentResource extends Resource
{
    protected static ?string $model = LibraryStaffAssignment::class;

    protected static ?string $modelLabel = 'Staff Assignment';

    protected static ?string $pluralModelLabel = 'Staff Assignments';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $cluster = Library::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Assignment Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('staff_id')
                            ->label('Staff Member')
                            ->searchable()
                            ->required()
                            ->getSearchResultsUsing(fn (string $search): array => MasterStaff::query()
                                ->where(function ($query) use ($search): void {
                                    $query
                                        ->where('emp_no', 'like', "%{$search}%")
                                        ->orWhere('first_name_en', 'like', "%{$search}%")
                                        ->orWhere('last_name_en', 'like', "%{$search}%");
                                })
                                ->limit(50)
                                ->get()
                                ->mapWithKeys(fn (MasterStaff $staff): array => [
                                    (string) $staff->getKey() => trim(Arr::join([
                                        $staff->emp_no,
                                        $staff->first_name_en,
                                        $staff->last_name_en,
                                    ], ' ')),
                                ])
                                ->toArray())
                            ->getOptionLabelUsing(function ($value) {
                                if (blank($value)) {
                                    return null;
                                }

                                $staff = MasterStaff::find($value);

                                return $staff
                                    ? trim(Arr::join([
                                        $staff->emp_no,
                                        $staff->first_name_en,
                                        $staff->last_name_en,
                                    ], ' '))
                                    : null;
                            }),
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
                        Forms\Components\DatePicker::make('assigned_date')
                            ->label('Assigned Date')
                            ->native(false)
                            ->displayFormat('Y-m-d'),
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
                Tables\Columns\TextColumn::make('staff.emp_no')
                    ->label('Emp #')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('staff.first_name_en')
                    ->label('First Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('staff.last_name_en')
                    ->label('Last Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('role_en')
                    ->label('Role (EN)')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('assigned_date')
                    ->label('Assigned Date')
                    ->date()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('assigned_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('staff_id')
                    ->relationship('staff', 'emp_no')
                    ->label('Staff'),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete staff assignment')
                    ->modalDescription('This will remove the staff assignment from the library module.')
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
            'index' => Pages\ListLibraryStaffAssignments::route('/'),
            'create' => Pages\CreateLibraryStaffAssignment::route('/create'),
            'edit' => Pages\EditLibraryStaffAssignment::route('/{record}/edit'),
        ];
    }
}
