<?php

namespace App\Filament\Admin\Clusters\Payroll\Resources;

use App\Filament\Admin\Clusters\Payroll\Payroll as PayrollCluster;
use App\Filament\Admin\Clusters\Payroll\Resources\PayrollPaysheetResource\Pages;
use App\Models\MasterStaff;
use App\Models\Payroll\PayrollPaysheet;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class PayrollPaysheetResource extends Resource
{
    protected static ?string $model = PayrollPaysheet::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-document-currency-dollar';

    public static function getCluster(): ?string
    {
        return PayrollCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Paysheets';
    }

    public static function form(Schema $schema): Schema
    {
        $months = collect(range(1, 12))->mapWithKeys(fn (int $month): array => [$month => date('F', mktime(0, 0, 0, $month, 1))])->all();

        return $schema->schema([
            Components\Section::make('Payroll Period')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('staff_id')
                        ->label('Staff Member')
                        ->relationship('staff', 'first_name_en')
                        ->getOptionLabelFromRecordUsing(static function (MasterStaff $record): string {
                            $first = trim($record->first_name_en ?? '');
                            $last = trim($record->last_name_en ?? '');
                            $name = trim($first.' '.$last);

                            return $name !== '' ? $name : ($record->emp_no ?? 'Unknown Staff');
                        })
                        ->required()
                        ->searchable()
                        ->preload(),
                    Forms\Components\TextInput::make('paysheetno')
                        ->label('Paysheet No.')
                        ->maxLength(100)
                        ->required(),
                    Forms\Components\TextInput::make('salary_year')
                        ->label('Salary Year')
                        ->numeric()
                        ->minValue(2000)
                        ->maxValue(2100)
                        ->required(),
                    Forms\Components\Select::make('salary_month')
                        ->label('Salary Month')
                        ->options($months)
                        ->required()
                        ->native(false)
                        ->unique(
                            table: 'payroll_paysheets',
                            column: 'salary_month',
                            ignorable: fn (?PayrollPaysheet $record) => $record,
                            modifyRuleUsing: fn ($rule, callable $get) => $rule
                                ->where('staff_id', $get('staff_id') ?? 0)
                                ->where('salary_year', $get('salary_year') ?? 0)
                        ),
                ]),
            Components\Section::make('Financial Totals')
                ->columns(3)
                ->schema([
                    Forms\Components\TextInput::make('gross_salary')
                        ->label('Gross Salary')
                        ->numeric()
                        ->default(0)
                        ->required()
                        ->prefix('Rs'),
                    Forms\Components\TextInput::make('total_deductions')
                        ->label('Total Deductions')
                        ->numeric()
                        ->default(0)
                        ->required()
                        ->prefix('Rs'),
                    Forms\Components\TextInput::make('net_salary')
                        ->label('Net Salary')
                        ->numeric()
                        ->default(0)
                        ->required()
                        ->prefix('Rs')
                        ->helperText('Ensure this equals Gross - Deductions.'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        $months = collect(range(1, 12))->mapWithKeys(fn (int $month): array => [$month => date('M', mktime(0, 0, 0, $month, 1))])->all();

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('staff.emp_no')
                    ->label('Emp No')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('staff.first_name_en')
                    ->label('Staff')
                    ->formatStateUsing(static function (?string $state, PayrollPaysheet $record): string {
                        $first = trim($record->staff->first_name_en ?? '');
                        $last = trim($record->staff->last_name_en ?? '');
                        $name = trim($first.' '.$last);

                        return $name !== '' ? $name : ($record->staff->emp_no ?? 'Staff');
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('paysheetno')
                    ->label('Paysheet No.')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('salary_year')
                    ->label('Year')
                    ->sortable(),
                Tables\Columns\TextColumn::make('salary_month')
                    ->label('Month')
                    ->formatStateUsing(fn (?int $state): ?string => $state ? $months[$state] ?? (string) $state : null)
                    ->sortable(),
                Tables\Columns\TextColumn::make('gross_salary')
                    ->label('Gross')
                    ->money('LKR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_deductions')
                    ->label('Deductions')
                    ->money('LKR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('net_salary')
                    ->label('Net')
                    ->money('LKR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('salary_year', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('salary_year')
                    ->label('Year')
                    ->options(fn () => PayrollPaysheet::query()
                        ->select('salary_year')
                        ->distinct()
                        ->orderByDesc('salary_year')
                        ->pluck('salary_year', 'salary_year')
                        ->toArray()),
                Tables\Filters\SelectFilter::make('salary_month')
                    ->label('Month')
                    ->options($months),
            ])
            ->recordActions([
                Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('staff.emp_no')
                            ->label('Employee No.'),
                        InfolistComponents\TextEntry::make('staff.first_name_en')
                            ->label('Staff Name')
                            ->state(static function (PayrollPaysheet $record): string {
                                $first = trim($record->staff->first_name_en ?? '');
                                $last = trim($record->staff->last_name_en ?? '');
                                $name = trim($first.' '.$last);

                                return $name !== '' ? $name : ($record->staff->emp_no ?? 'Staff');
                            }),
                        InfolistComponents\TextEntry::make('paysheetno')
                            ->label('Paysheet No.'),
                        InfolistComponents\TextEntry::make('salary_year')
                            ->label('Year'),
                        InfolistComponents\TextEntry::make('salary_month')
                            ->label('Month')
                            ->formatStateUsing(fn (?int $state): ?string => $state ? date('F', mktime(0, 0, 0, $state, 1)) : null),
                        InfolistComponents\TextEntry::make('gross_salary')
                            ->label('Gross Salary')
                            ->money('LKR'),
                        InfolistComponents\TextEntry::make('total_deductions')
                            ->label('Total Deductions')
                            ->money('LKR'),
                        InfolistComponents\TextEntry::make('net_salary')
                            ->label('Net Salary')
                            ->money('LKR'),
                    ]),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (PayrollPaysheet $record): void {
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
                                if ($record instanceof PayrollPaysheet) {
                                    $record->deleted_by = Auth::id();
                                    $record->saveQuietly();
                                }
                            }
                        }),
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
            'index' => Pages\ListPayrollPaysheets::route('/'),
            'create' => Pages\CreatePayrollPaysheet::route('/create'),
            'edit' => Pages\EditPayrollPaysheet::route('/{record}/edit'),
        ];
    }

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }

    public static function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
