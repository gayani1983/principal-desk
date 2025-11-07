<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffEducationalQualificationResource\Pages;
use App\Filament\Admin\Clusters\StaffManagement\StaffManagement as StaffManagementCluster;
use App\Models\MasterStaff;
use App\Models\Staff\StaffEducationalQualification;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StaffEducationalQualificationResource extends Resource
{
    protected static ?string $model = StaffEducationalQualification::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-academic-cap';

    public static function getCluster(): ?string
    {
        return StaffManagementCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Educational Qualifications';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Qualification Details')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('staff_id')
                        ->label('Staff Member')
                        ->relationship('staff', 'first_name_en')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->getOptionLabelFromRecordUsing(static function (MasterStaff $record): string {
                            $name = trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? ''));

                            return $name !== ''
                                ? ($record->emp_no ? $name.' ['.$record->emp_no.']' : $name)
                                : ($record->emp_no ?? ('Staff #'.$record->getKey()));
                        }),
                    Forms\Components\TextInput::make('qualification_name')
                        ->label('Qualification')
                        ->required()
                        ->maxLength(191),
                    Forms\Components\TextInput::make('institution')
                        ->label('Institution')
                        ->required()
                        ->maxLength(191),
                    Forms\Components\DatePicker::make('effective_date')
                        ->label('Effective Date')
                        ->native(false),
                    Forms\Components\TagsInput::make('subjects')
                        ->label('Subjects')
                        ->placeholder('Add subject')
                        ->helperText('List of associated subjects (optional).')
                        ->splitKeys([','])
                        ->nullable(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('staff.first_name_en')
                    ->label('Staff Member')
                    ->formatStateUsing(static function ($state, StaffEducationalQualification $record): string {
                        $staff = $record->staff;

                        if (! $staff) {
                            return 'Staff #'.$record->staff_id;
                        }

                        $name = trim(($staff->first_name_en ?? '').' '.($staff->last_name_en ?? ''));

                        return $staff->emp_no
                            ? ($name !== '' ? $name.' ['.$staff->emp_no.']' : $staff->emp_no)
                            : ($name !== '' ? $name : 'Staff #'.$staff->getKey());
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('qualification_name')
                    ->label('Qualification')
                    ->formatStateUsing(static fn (?string $state): ?string => $state ? Str::of($state)->limit(40) : null)
                    ->tooltip(static fn (?string $state): ?string => $state)
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('institution')
                    ->label('Institution')
                    ->formatStateUsing(static fn (?string $state): ?string => $state ? Str::of($state)->limit(40) : null)
                    ->tooltip(static fn (?string $state): ?string => $state)
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('effective_date')
                    ->label('Effective Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('subjects_summary')
                    ->label('Subjects')
                    ->state(static fn (StaffEducationalQualification $record): ?string => collect($record->subjects ?? [])
                        ->filter()
                        ->map(static fn ($subject): string => Str::of((string) $subject)->squish())
                        ->join(', '))
                    ->formatStateUsing(static fn (?string $state): ?string => $state ? Str::of($state)->limit(60) : null)
                    ->tooltip(static fn (?string $state): ?string => $state)
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('effective_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('staff_id')
                    ->label('Staff Member')
                    ->relationship('staff', 'first_name_en'),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (StaffEducationalQualification $record): void {
                        $record->deleted_by = Auth::id();
                        $record->saveQuietly();
                    })
                    ->color('danger'),
            ])
            ->toolbarActions([
                Actions\CreateAction::make(),
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make()
                        ->before(static function ($records): void {
                            foreach ($records as $record) {
                                if ($record instanceof StaffEducationalQualification) {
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
            'index' => Pages\ListStaffEducationalQualifications::route('/'),
            'create' => Pages\CreateStaffEducationalQualification::route('/create'),
            'edit' => Pages\EditStaffEducationalQualification::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Educational Qualification';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Educational Qualifications';
    }
}
