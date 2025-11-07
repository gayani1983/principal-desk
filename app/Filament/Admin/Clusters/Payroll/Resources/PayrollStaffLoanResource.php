<?php

namespace App\Filament\Admin\Clusters\Payroll\Resources;

use App\Filament\Admin\Clusters\Payroll\Payroll as PayrollCluster;
use App\Filament\Admin\Clusters\Payroll\Resources\PayrollStaffLoanResource\Pages;
use App\Models\MasterStaff;
use App\Models\Payroll\PayrollComponentType;
use App\Models\Payroll\PayrollStaffLoan;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class PayrollStaffLoanResource extends Resource
{
    protected static ?string $model = PayrollStaffLoan::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-briefcase';

    public static function getCluster(): ?string
    {
        return PayrollCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Staff Loans';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Loan Basics')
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
                    Forms\Components\Select::make('payroll_component_type_id')
                        ->label('Loan Component')
                        ->relationship('componentType', 'name_en', modifyQueryUsing: fn ($query) => $query->where('is_loan_type', true))
                        ->getOptionLabelFromRecordUsing(static fn (PayrollComponentType $record): string => sprintf('%s - %s', $record->component_code, $record->name_en))
                        ->required()
                        ->searchable()
                        ->preload(),
                    Forms\Components\TextInput::make('total_loan_amount')
                        ->label('Total Loan Amount')
                        ->numeric()
                        ->required()
                        ->prefix('Rs'),
                    Forms\Components\TextInput::make('monthly_deduction_amount')
                        ->label('Monthly Deduction')
                        ->numeric()
                        ->required()
                        ->prefix('Rs'),
                    Forms\Components\DatePicker::make('start_date')
                        ->label('Start Date')
                        ->native(false)
                        ->required(),
                    Forms\Components\DatePicker::make('end_date')
                        ->label('Expected End Date')
                        ->native(false)
                        ->nullable(),
                    Forms\Components\TextInput::make('loan_account_number')
                        ->label('Loan Account Number')
                        ->maxLength(100)
                        ->nullable(),
                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            'active' => 'Active',
                            'completed' => 'Completed',
                            'on_hold' => 'On Hold',
                        ])
                        ->default('active')
                        ->required()
                        ->native(false),
                ]),
            Components\Section::make('Remarks')
                ->schema([
                    Forms\Components\Textarea::make('remarks_en')
                        ->label('Remarks (English)')
                        ->nullable()
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('remarks_ta_uni')
                        ->label('Remarks (Tamil - Unicode)')
                        ->nullable()
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('remarks_si_uni')
                        ->label('Remarks (Sinhala - Unicode)')
                        ->nullable()
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('remarks_ta_ttf')
                        ->label('Remarks (Tamil - TTF)')
                        ->nullable()
                        ->columnSpanFull(),
                    Forms\Components\Textarea::make('remarks_si_ttf')
                        ->label('Remarks (Sinhala - TTF)')
                        ->nullable()
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('staff.emp_no')
                    ->label('Emp No')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('staff.first_name_en')
                    ->label('Staff')
                    ->formatStateUsing(static function (?string $state, PayrollStaffLoan $record): string {
                        $first = trim($record->staff->first_name_en ?? '');
                        $last = trim($record->staff->last_name_en ?? '');
                        $name = trim($first.' '.$last);

                        return $name !== '' ? $name : ($record->staff->emp_no ?? 'Staff');
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('componentType.component_code')
                    ->label('Component')
                    ->formatStateUsing(static function (?string $state, PayrollStaffLoan $record): string {
                        $code = $record->componentType->component_code ?? '';
                        $name = $record->componentType->name_en ?? '';

                        return trim($code.' - '.$name);
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('total_loan_amount')
                    ->label('Total')
                    ->money('LKR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('monthly_deduction_amount')
                    ->label('Monthly Deduction')
                    ->money('LKR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('start_date')
                    ->label('Start Date')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'success' => 'completed',
                        'warning' => 'on_hold',
                        'primary' => 'active',
                    ])
                    ->sortable(),
            ])
            ->defaultSort('start_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'active' => 'Active',
                        'completed' => 'Completed',
                        'on_hold' => 'On Hold',
                    ]),
                Tables\Filters\SelectFilter::make('payroll_component_type_id')
                    ->label('Component')
                    ->relationship('componentType', 'component_code')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('staff.emp_no')
                            ->label('Employee No.'),
                        InfolistComponents\TextEntry::make('staff.first_name_en')
                            ->label('Staff Name')
                            ->state(static function (PayrollStaffLoan $record): string {
                                $first = trim($record->staff->first_name_en ?? '');
                                $last = trim($record->staff->last_name_en ?? '');
                                $name = trim($first.' '.$last);

                                return $name !== '' ? $name : ($record->staff->emp_no ?? 'Staff');
                            }),
                        InfolistComponents\TextEntry::make('componentType.component_code')
                            ->label('Component Code'),
                        InfolistComponents\TextEntry::make('componentType.name_en')
                            ->label('Component Name'),
                        InfolistComponents\TextEntry::make('total_loan_amount')
                            ->label('Total Loan Amount')
                            ->money('LKR'),
                        InfolistComponents\TextEntry::make('monthly_deduction_amount')
                            ->label('Monthly Deduction')
                            ->money('LKR'),
                        InfolistComponents\TextEntry::make('start_date')
                            ->label('Start Date')
                            ->date(),
                        InfolistComponents\TextEntry::make('end_date')
                            ->label('Expected End Date')
                            ->date(),
                        InfolistComponents\TextEntry::make('loan_account_number')
                            ->label('Loan Account Number'),
                        InfolistComponents\TextEntry::make('status')
                            ->label('Status')
                            ->badge(),
                        InfolistComponents\TextEntry::make('remarks_en')
                            ->label('Remarks (English)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('remarks_ta_uni')
                            ->label('Remarks (Tamil - Unicode)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('remarks_si_uni')
                            ->label('Remarks (Sinhala - Unicode)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('remarks_ta_ttf')
                            ->label('Remarks (Tamil - TTF)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('remarks_si_ttf')
                            ->label('Remarks (Sinhala - TTF)')
                            ->columnSpanFull(),
                    ]),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (PayrollStaffLoan $record): void {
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
                                if ($record instanceof PayrollStaffLoan) {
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
            'index' => Pages\ListPayrollStaffLoans::route('/'),
            'create' => Pages\CreatePayrollStaffLoan::route('/create'),
            'edit' => Pages\EditPayrollStaffLoan::route('/{record}/edit'),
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
