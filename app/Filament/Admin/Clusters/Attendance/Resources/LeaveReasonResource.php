<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources;

use App\Filament\Admin\Clusters\Attendance\Attendance as AttendanceCluster;
use App\Filament\Admin\Clusters\Attendance\Resources\LeaveReasonResource\Pages;
use App\Models\Attendance\LeaveReason;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class LeaveReasonResource extends Resource
{
    protected static ?string $model = LeaveReason::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-question-mark-circle';

    public static function getCluster(): ?string
    {
        return AttendanceCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Leave Reasons';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Reason Details')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('reason_text_en')
                        ->label('Reason (EN)')
                        ->required()
                        ->maxLength(191),
                    Forms\Components\TextInput::make('reason_text_ta_uni')
                        ->label('Reason (TA)')
                        ->maxLength(191),
                    Forms\Components\TextInput::make('reason_text_si_uni')
                        ->label('Reason (SI)')
                        ->maxLength(191),
                    Forms\Components\TextInput::make('reason_text_ta_ttf')
                        ->label('Reason (TA TTF)')
                        ->maxLength(191),
                    Forms\Components\TextInput::make('reason_text_si_ttf')
                        ->label('Reason (SI TTF)')
                        ->maxLength(191),
                ]),
            Components\Section::make('Additional Details')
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
                Tables\Columns\TextColumn::make('reason_text_en')
                    ->label('Reason')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('reason_text_en')
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (LeaveReason $record): void {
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
                                if ($record instanceof LeaveReason) {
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
            'index' => Pages\ListLeaveReasons::route('/'),
            'create' => Pages\CreateLeaveReason::route('/create'),
            'edit' => Pages\EditLeaveReason::route('/{record}/edit'),
        ];
    }

    public static function getModelLabel(): string
    {
        return 'Leave Reason';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Leave Reasons';
    }
}
