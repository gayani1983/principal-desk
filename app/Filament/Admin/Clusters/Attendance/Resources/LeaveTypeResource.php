<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources;

use App\Filament\Admin\Clusters\Attendance\Attendance as AttendanceCluster;
use App\Filament\Admin\Clusters\Attendance\Resources\LeaveTypeResource\Pages;
use App\Models\Attendance\LeaveType;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class LeaveTypeResource extends Resource
{
    protected static ?string $model = LeaveType::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    public static function getCluster(): ?string
    {
        return AttendanceCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Leave Types';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Leave Type Details')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name_en')
                        ->label('Name (EN)')
                        ->required()
                        ->maxLength(191),
                    Forms\Components\TextInput::make('name_ta_uni')
                        ->label('Name (TA)')
                        ->maxLength(191),
                    Forms\Components\TextInput::make('name_si_uni')
                        ->label('Name (SI)')
                        ->maxLength(191),
                    Forms\Components\TextInput::make('name_ta_ttf')
                        ->label('Name (TA TTF)')
                        ->maxLength(191),
                    Forms\Components\TextInput::make('name_si_ttf')
                        ->label('Name (SI TTF)')
                        ->maxLength(191),
                    Forms\Components\TextInput::make('max_allowed_days')
                        ->label('Max Allowed Days')
                        ->numeric()
                        ->minValue(0)
                        ->required(),
                ]),
            Components\Section::make('Descriptions')
                ->columns(2)
                ->schema([
                    Forms\Components\Textarea::make('description_en')
                        ->label('Description (EN)')
                        ->rows(3),
                    Forms\Components\Textarea::make('description_ta_uni')
                        ->label('Description (TA)')
                        ->rows(3),
                    Forms\Components\Textarea::make('description_si_uni')
                        ->label('Description (SI)')
                        ->rows(3),
                    Forms\Components\Textarea::make('description_ta_ttf')
                        ->label('Description (TA TTF)')
                        ->rows(3),
                    Forms\Components\Textarea::make('description_si_ttf')
                        ->label('Description (SI TTF)')
                        ->rows(3),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name_en')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('max_allowed_days')
                    ->label('Max Days')
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('name_en')
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (LeaveType $record): void {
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
                                if ($record instanceof LeaveType) {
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
            'index' => Pages\ListLeaveTypes::route('/'),
            'create' => Pages\CreateLeaveType::route('/create'),
            'edit' => Pages\EditLeaveType::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Leave Type';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Leave Types';
    }
}
