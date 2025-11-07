<?php

namespace App\Filament\Admin\Clusters\Payroll\Resources;

use App\Filament\Admin\Clusters\Payroll\Payroll as PayrollCluster;
use App\Filament\Admin\Clusters\Payroll\Resources\PayrollComponentTypeResource\Pages;
use App\Models\Payroll\PayrollComponentType;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class PayrollComponentTypeResource extends Resource
{
    protected static ?string $model = PayrollComponentType::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-group';

    public static function getCluster(): ?string
    {
        return PayrollCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Component Types';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Component Details')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('component_code')
                        ->label('Component Code')
                        ->required()
                        ->maxLength(50)
                        ->unique(table: 'payroll_component_types', column: 'component_code', ignorable: fn (?PayrollComponentType $record) => $record),
                    Forms\Components\Select::make('type')
                        ->label('Type')
                        ->options([
                            'allowance' => 'Allowance',
                            'deduction' => 'Deduction',
                        ])
                        ->required()
                        ->native(false),
                    Forms\Components\TextInput::make('name_en')
                        ->label('Name (English)')
                        ->required()
                        ->maxLength(191)
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('name_ta_uni')
                        ->label('Name (Tamil - Unicode)')
                        ->maxLength(191)
                        ->nullable(),
                    Forms\Components\TextInput::make('name_si_uni')
                        ->label('Name (Sinhala - Unicode)')
                        ->maxLength(191)
                        ->nullable(),
                    Forms\Components\TextInput::make('name_ta_ttf')
                        ->label('Name (Tamil - TTF)')
                        ->maxLength(191)
                        ->nullable(),
                    Forms\Components\TextInput::make('name_si_ttf')
                        ->label('Name (Sinhala - TTF)')
                        ->maxLength(191)
                        ->nullable(),
                    Forms\Components\Toggle::make('is_loan_type')
                        ->label('Marks Loan Component')
                        ->inline(false)
                        ->default(false),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('component_code')
                    ->label('Code')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->colors([
                        'success' => 'allowance',
                        'danger' => 'deduction',
                    ])
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_loan_type')
                    ->label('Loan')
                    ->boolean(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('component_code')
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->label('Type')
                    ->options([
                        'allowance' => 'Allowance',
                        'deduction' => 'Deduction',
                    ]),
                Tables\Filters\TernaryFilter::make('is_loan_type')
                    ->label('Loan Component')
                    ->placeholder('All')
                    ->queries(
                        fn ($query) => $query->where('is_loan_type', true),
                        fn ($query) => $query->where('is_loan_type', false),
                    ),
            ])
            ->recordActions([
                Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('component_code')
                            ->label('Component Code'),
                        InfolistComponents\TextEntry::make('type')
                            ->label('Type')
                            ->badge(),
                        InfolistComponents\IconEntry::make('is_loan_type')
                            ->label('Loan Component')
                            ->boolean(),
                        InfolistComponents\TextEntry::make('name_en')
                            ->label('Name (English)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('name_ta_uni')
                            ->label('Name (Tamil - Unicode)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('name_si_uni')
                            ->label('Name (Sinhala - Unicode)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('name_ta_ttf')
                            ->label('Name (Tamil - TTF)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('name_si_ttf')
                            ->label('Name (Sinhala - TTF)')
                            ->columnSpanFull(),
                    ]),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (PayrollComponentType $record): void {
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
                                if ($record instanceof PayrollComponentType) {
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
            'index' => Pages\ListPayrollComponentTypes::route('/'),
            'create' => Pages\CreatePayrollComponentType::route('/create'),
            'edit' => Pages\EditPayrollComponentType::route('/{record}/edit'),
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
