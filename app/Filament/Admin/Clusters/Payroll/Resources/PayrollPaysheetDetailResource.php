<?php

namespace App\Filament\Admin\Clusters\Payroll\Resources;

use App\Filament\Admin\Clusters\Payroll\Payroll as PayrollCluster;
use App\Filament\Admin\Clusters\Payroll\Resources\PayrollPaysheetDetailResource\Pages;
use App\Models\Payroll\PayrollComponentType;
use App\Models\Payroll\PayrollPaysheet;
use App\Models\Payroll\PayrollPaysheetDetail;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class PayrollPaysheetDetailResource extends Resource
{
    protected static ?string $model = PayrollPaysheetDetail::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-list-bullet';

    public static function getCluster(): ?string
    {
        return PayrollCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Paysheet Details';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Line Item')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('payroll_paysheet_id')
                        ->label('Paysheet')
                        ->relationship('paysheet', 'paysheetno')
                        ->getOptionLabelFromRecordUsing(static function (PayrollPaysheet $record): string {
                            $staff = $record->staff;
                            $first = trim($staff->first_name_en ?? '');
                            $last = trim($staff->last_name_en ?? '');
                            $name = trim($first.' '.$last);
                            $display = $name !== '' ? $name : ($staff->emp_no ?? 'Staff');

                            return sprintf('%s - %s (%d/%02d)', $record->paysheetno, $display, $record->salary_year, $record->salary_month);
                        })
                        ->required()
                        ->searchable()
                        ->preload(),
                    Forms\Components\Select::make('payroll_component_type_id')
                        ->label('Component Type')
                        ->relationship('componentType', 'name_en')
                        ->getOptionLabelFromRecordUsing(static fn (PayrollComponentType $record): string => sprintf('%s - %s', $record->component_code, $record->name_en))
                        ->required()
                        ->searchable()
                        ->preload()
                        ->unique(
                            table: 'payroll_paysheet_details',
                            column: 'payroll_component_type_id',
                            ignorable: fn (?PayrollPaysheetDetail $record) => $record,
                            modifyRuleUsing: fn ($rule, callable $get) => $rule->where('payroll_paysheet_id', $get('payroll_paysheet_id') ?? 0)
                        ),
                    Forms\Components\TextInput::make('amount')
                        ->label('Amount')
                        ->numeric()
                        ->required()
                        ->prefix('Rs'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('paysheet.paysheetno')
                    ->label('Paysheet No.')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('paysheet.staff.first_name_en')
                    ->label('Staff')
                    ->formatStateUsing(static function (?string $state, PayrollPaysheetDetail $record): string {
                        $staff = $record->paysheet->staff;
                        $first = trim($staff->first_name_en ?? '');
                        $last = trim($staff->last_name_en ?? '');
                        $name = trim($first.' '.$last);

                        return $name !== '' ? $name : ($staff->emp_no ?? 'Staff');
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('componentType.component_code')
                    ->label('Component')
                    ->formatStateUsing(static function (?string $state, PayrollPaysheetDetail $record): string {
                        $code = $record->componentType->component_code ?? '';
                        $name = $record->componentType->name_en ?? '';

                        return trim($code.' - '.$name);
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('amount')
                    ->label('Amount')
                    ->money('LKR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('payroll_paysheet_id')
                    ->label('Paysheet')
                    ->relationship('paysheet', 'paysheetno')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('payroll_component_type_id')
                    ->label('Component')
                    ->relationship('componentType', 'component_code')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('paysheet.paysheetno')
                            ->label('Paysheet No.'),
                        InfolistComponents\TextEntry::make('paysheet.staff.emp_no')
                            ->label('Employee No.'),
                        InfolistComponents\TextEntry::make('paysheet.staff.first_name_en')
                            ->label('Staff Name')
                            ->state(static function (PayrollPaysheetDetail $record): string {
                                $staff = $record->paysheet->staff;
                                $first = trim($staff->first_name_en ?? '');
                                $last = trim($staff->last_name_en ?? '');
                                $name = trim($first.' '.$last);

                                return $name !== '' ? $name : ($staff->emp_no ?? 'Staff');
                            }),
                        InfolistComponents\TextEntry::make('componentType.component_code')
                            ->label('Component Code'),
                        InfolistComponents\TextEntry::make('componentType.name_en')
                            ->label('Component Name'),
                        InfolistComponents\TextEntry::make('amount')
                            ->label('Amount')
                            ->money('LKR'),
                    ]),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (PayrollPaysheetDetail $record): void {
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
                                if ($record instanceof PayrollPaysheetDetail) {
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
            'index' => Pages\ListPayrollPaysheetDetails::route('/'),
            'create' => Pages\CreatePayrollPaysheetDetail::route('/create'),
            'edit' => Pages\EditPayrollPaysheetDetail::route('/{record}/edit'),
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
