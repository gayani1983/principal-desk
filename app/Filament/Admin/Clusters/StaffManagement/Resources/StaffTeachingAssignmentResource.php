<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffTeachingAssignmentResource\Pages;
use App\Filament\Admin\Clusters\StaffManagement\StaffManagement as StaffManagementCluster;
use App\Models\MasterStaff;
use App\Models\Staff\StaffTeachingAssignment;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class StaffTeachingAssignmentResource extends Resource
{
    protected static ?string $model = StaffTeachingAssignment::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-academic-cap';

    public static function getCluster(): ?string
    {
        return StaffManagementCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Teaching Assignments';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Assignment Details')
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
                    Forms\Components\TextInput::make('school_year')
                        ->label('School Year')
                        ->required()
                        ->maxLength(9),
                    Forms\Components\TextInput::make('grade')
                        ->label('Grade')
                        ->required()
                        ->maxLength(50),
                    Forms\Components\TextInput::make('subject')
                        ->label('Subject')
                        ->required()
                        ->maxLength(191),
                    Forms\Components\Toggle::make('is_document_attached')
                        ->label('Document Attached')
                        ->default(false),
                    Forms\Components\TextInput::make('evidence_url')
                        ->label('Evidence URL')
                        ->url()
                        ->maxLength(2048)
                        ->helperText('Optional link to supporting document.'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('staff.first_name_en')
                    ->label('Staff Member')
                    ->formatStateUsing(static function ($state, StaffTeachingAssignment $record): string {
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
                Tables\Columns\TextColumn::make('school_year')
                    ->label('Year')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('grade')
                    ->label('Grade')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('subject')
                    ->label('Subject')
                    ->limit(40)
                    ->searchable()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_document_attached')
                    ->label('Document')
                    ->boolean(),
                Tables\Columns\TextColumn::make('evidence_url')
                    ->label('Evidence URL')
                    ->url(fn (StaffTeachingAssignment $record): ?string => $record->evidence_url, shouldOpenInNewTab: true)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('school_year', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('school_year')
                    ->label('Year')
                    ->options(fn () => StaffTeachingAssignment::query()
                        ->select('school_year')
                        ->distinct()
                        ->orderBy('school_year', 'desc')
                        ->pluck('school_year', 'school_year')
                        ->toArray()),
                Tables\Filters\SelectFilter::make('staff_id')
                    ->label('Staff Member')
                    ->relationship('staff', 'first_name_en'),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (StaffTeachingAssignment $record): void {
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
                                if ($record instanceof StaffTeachingAssignment) {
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
            'index' => Pages\ListStaffTeachingAssignments::route('/'),
            'create' => Pages\CreateStaffTeachingAssignment::route('/create'),
            'edit' => Pages\EditStaffTeachingAssignment::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Teaching Assignment';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Teaching Assignments';
    }
}
