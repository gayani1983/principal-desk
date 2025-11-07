<?php

namespace App\Filament\Admin\Clusters\StaffManagement\Resources;

use App\Filament\Admin\Clusters\StaffManagement\Resources\StaffPromotionHistoryResource\Pages;
use App\Filament\Admin\Clusters\StaffManagement\StaffManagement as StaffManagementCluster;
use App\Models\MasterStaff;
use App\Models\Staff\StaffPromotionHistory;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class StaffPromotionHistoryResource extends Resource
{
    protected static ?string $model = StaffPromotionHistory::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-arrow-up-circle';

    public static function getCluster(): ?string
    {
        return StaffManagementCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Promotion History';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Promotion Details')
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
                    Forms\Components\TextInput::make('promoted_grade')
                        ->label('Promoted Grade / Title')
                        ->required()
                        ->maxLength(191),
                    Forms\Components\DatePicker::make('promotion_date')
                        ->label('Promotion Date')
                        ->native(false),
                    Forms\Components\DatePicker::make('effective_date')
                        ->label('Effective Date')
                        ->native(false)
                        ->rule('after_or_equal:promotion_date'),
                    Forms\Components\TextInput::make('evidence_url')
                        ->label('Evidence URL')
                        ->url()
                        ->maxLength(2048)
                        ->helperText('Optional link to the promotion letter.'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('staff.first_name_en')
                    ->label('Staff Member')
                    ->formatStateUsing(static function ($state, StaffPromotionHistory $record): string {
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
                Tables\Columns\TextColumn::make('promoted_grade')
                    ->label('Promoted Grade')
                    ->limit(40)
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('promotion_date')
                    ->label('Promotion Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('effective_date')
                    ->label('Effective Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('evidence_url')
                    ->label('Evidence URL')
                    ->url(fn (StaffPromotionHistory $record): ?string => $record->evidence_url, shouldOpenInNewTab: true)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('promotion_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('staff_id')
                    ->label('Staff Member')
                    ->relationship('staff', 'first_name_en'),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (StaffPromotionHistory $record): void {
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
                                if ($record instanceof StaffPromotionHistory) {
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
            'index' => Pages\ListStaffPromotionHistory::route('/'),
            'create' => Pages\CreateStaffPromotionHistory::route('/create'),
            'edit' => Pages\EditStaffPromotionHistory::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Promotion Record';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Promotion History';
    }
}
