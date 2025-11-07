<?php

namespace App\Filament\Admin\Clusters\Finance\Resources;

use App\Filament\Admin\Clusters\Finance\Finance as FinanceCluster;
use App\Filament\Admin\Clusters\Finance\Resources\FinanceStaffResource\Pages;
use App\Models\Finance\FinanceStaff;
use App\Models\MasterStaff;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class FinanceStaffResource extends Resource
{
    protected static ?string $model = FinanceStaff::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-user-group';

    public static function getCluster(): ?string
    {
        return FinanceCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Staff Roles';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Staff Assignment')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('staff_id')
                        ->label('Staff Member')
                        ->relationship('staff', 'first_name_en')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->rule(static function (?FinanceStaff $record): string {
                            $ignore = $record?->getKey();

                            return 'unique:finance_staff,staff_id'.($ignore ? ','.$ignore : '');
                        })
                        ->getOptionLabelFromRecordUsing(static function (MasterStaff $record): string {
                            $first = trim((string) $record->first_name_en);
                            $last = trim((string) $record->last_name_en);
                            $name = trim($first.' '.$last);

                            if ($name !== '') {
                                return $name;
                            }

                            if ($record->emp_no !== null) {
                                return $record->emp_no;
                            }

                            return 'Staff #'.$record->getKey();
                        }),
                    Forms\Components\DatePicker::make('assigned_date')
                        ->label('Assigned Date'),
                ]),
            Components\Section::make('Roles')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('role_en')
                        ->label('Role (EN)')
                        ->required()
                        ->maxLength(191),
                    Forms\Components\TextInput::make('role_ta_uni')
                        ->label('Role (TA)')
                        ->maxLength(191),
                    Forms\Components\TextInput::make('role_si_uni')
                        ->label('Role (SI)')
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
                        ->rows(3),
                    Forms\Components\Textarea::make('notes_ta_uni')
                        ->label('Notes (TA)')
                        ->rows(3),
                    Forms\Components\Textarea::make('notes_si_uni')
                        ->label('Notes (SI)')
                        ->rows(3),
                    Forms\Components\Textarea::make('notes_ta_ttf')
                        ->label('Notes (TA TTF)')
                        ->rows(3),
                    Forms\Components\Textarea::make('notes_si_ttf')
                        ->label('Notes (SI TTF)')
                        ->rows(3),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('staff.first_name_en')
                    ->label('Staff Member')
                    ->formatStateUsing(static function ($state, FinanceStaff $record): string {
                        $staff = $record->staff;
                        if ($staff instanceof MasterStaff) {
                            $first = trim((string) $staff->first_name_en);
                            $last = trim((string) $staff->last_name_en);
                            $name = trim($first.' '.$last);

                            if ($name !== '') {
                                return $name;
                            }

                            if ($staff->emp_no !== null) {
                                return $staff->emp_no;
                            }
                        }

                        return 'Staff #'.$record->staff_id;
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('role_en')
                    ->label('Role (EN)')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('assigned_date')
                    ->label('Assigned')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->before(static function (FinanceStaff $record): void {
                        $record->deleted_by = Auth::id();
                        $record->saveQuietly();
                    }),
            ])
            ->toolbarActions([
                Actions\CreateAction::make(),
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->before(static function ($records): void {
                            foreach ($records as $record) {
                                if ($record instanceof FinanceStaff) {
                                    $record->deleted_by = Auth::id();
                                    $record->saveQuietly();
                                }
                            }
                        }),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFinanceStaff::route('/'),
            'create' => Pages\CreateFinanceStaff::route('/create'),
            'edit' => Pages\EditFinanceStaff::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Finance Staff';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Finance Staff';
    }
}
