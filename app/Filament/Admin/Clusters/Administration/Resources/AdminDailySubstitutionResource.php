<?php

namespace App\Filament\Admin\Clusters\Administration\Resources;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminDailySubstitutionResource\Pages;
use App\Models\Admin\AdminDailySubstitution;
use App\Models\MasterStaff;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Unique;

class AdminDailySubstitutionResource extends Resource
{
    protected static ?string $model = AdminDailySubstitution::class;

    protected static ?string $cluster = Administration::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-arrows-right-left';

    protected static ?string $navigationLabel = 'Daily Substitutions';

    protected static ?int $navigationSort = 12;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Substitution Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\DatePicker::make('substitution_date')
                            ->label('Date')
                            ->required()
                            ->native(false)
                            ->displayFormat('Y-m-d')
                            ->closeOnDateSelection(),
                        Forms\Components\Select::make('class_allocation_id')
                            ->label('Class')
                            ->relationship('classAllocation', 'class_name')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(
                                static fn ($record): string => sprintf('%s (%s)', $record->class_name ?? 'Class', $record->class_code ?? 'N/A')
                            )
                            ->unique(
                                ignoreRecord: true,
                                modifyRuleUsing: static fn (Unique $rule, callable $get) => $rule
                                    ->where('period_time_slot_id', $get('period_time_slot_id'))
                                    ->where('substitution_date', $get('substitution_date'))
                            ),
                        Forms\Components\Select::make('period_time_slot_id')
                            ->label('Period')
                            ->relationship('periodTimeSlot', 'period_code')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(
                                static fn ($record): string => sprintf('%s (%s-%s)', $record->period_code, $record->start_time, $record->end_time)
                            ),
                        Forms\Components\Select::make('original_staff_id')
                            ->label('Original Teacher')
                            ->relationship('originalStaff', 'first_name_en')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(
                                static fn ($record): string => trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? '')) ?: ($record->emp_no ?? 'Staff')
                            ),
                        Forms\Components\Select::make('substitute_staff_id')
                            ->label('Substitute Teacher')
                            ->relationship('substituteStaff', 'first_name_en')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->getOptionLabelFromRecordUsing(
                                static fn ($record): string => trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? '')) ?: ($record->emp_no ?? 'Staff')
                            )
                            ->rule('different:original_staff_id'),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending',
                                'confirmed' => 'Confirmed',
                                'cancelled' => 'Cancelled',
                            ])
                            ->default('pending')
                            ->native(false),
                        Forms\Components\Textarea::make('reason')
                            ->label('Reason')
                            ->rows(3)
                            ->columnSpanFull()
                            ->nullable(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('substitution_date')
                    ->label('Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('class_allocation_id')
                    ->label('Class')
                    ->formatStateUsing(
                        static fn (AdminDailySubstitution $record): string => $record->classAllocation
                            ? sprintf('%s (%s)', $record->classAllocation->class_name ?? 'Class', $record->classAllocation->class_code ?? 'N/A')
                            : 'Class'
                    )
                    ->wrap(),
                Tables\Columns\TextColumn::make('periodTimeSlot.period_code')
                    ->label('Period')
                    ->sortable(),
                Tables\Columns\TextColumn::make('original_staff_id')
                    ->label('Original Teacher')
                    ->formatStateUsing(static fn (AdminDailySubstitution $record): string => self::formatStaffName($record->originalStaff))
                    ->wrap(),
                Tables\Columns\TextColumn::make('substitute_staff_id')
                    ->label('Substitute Teacher')
                    ->formatStateUsing(static fn (AdminDailySubstitution $record): string => self::formatStaffName($record->substituteStaff))
                    ->wrap(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'confirmed' => 'success',
                        'cancelled' => 'gray',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'cancelled' => 'Cancelled',
                    ]),
                Filter::make('date_range')
                    ->form([
                        Forms\Components\DatePicker::make('from'),
                        Forms\Components\DatePicker::make('until'),
                    ])
                    ->query(static function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, static fn ($q, $from) => $q->whereDate('substitution_date', '>=', $from))
                            ->when($data['until'] ?? null, static fn ($q, $until) => $q->whereDate('substitution_date', '<=', $until));
                    })
                    ->indicateUsing(static function (array $data): array {
                        $indicators = [];

                        if ($data['from'] ?? null) {
                            $indicators[] = 'From '.$data['from'];
                        }

                        if ($data['until'] ?? null) {
                            $indicators[] = 'Until '.$data['until'];
                        }

                        return $indicators;
                    }),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete substitution')
                    ->modalDescription('This will remove the substitution record.')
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
            'index' => Pages\ListAdminDailySubstitutions::route('/'),
            'create' => Pages\CreateAdminDailySubstitution::route('/create'),
            'view' => Pages\ViewAdminDailySubstitution::route('/{record}'),
            'edit' => Pages\EditAdminDailySubstitution::route('/{record}/edit'),
        ];
    }

    protected static function formatStaffName(?MasterStaff $staff): string
    {
        if (! $staff) {
            return 'Staff';
        }

        $fullName = trim(($staff->first_name_en ?? '').' '.($staff->last_name_en ?? ''));

        return $fullName !== '' ? $fullName : ($staff->emp_no ?? 'Staff');
    }
}
