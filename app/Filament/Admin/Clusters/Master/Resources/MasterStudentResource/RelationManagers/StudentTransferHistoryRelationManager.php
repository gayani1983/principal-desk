<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterStudentResource\RelationManagers;

use App\Models\Student\StudentTransferHistory;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StudentTransferHistoryRelationManager extends RelationManager
{
    protected static string $relationship = 'studentTransferHistories';

    protected static ?string $title = 'Transfer History';

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make()
                ->schema([
                    Forms\Components\TextInput::make('previous_school_name')
                        ->label('Previous School')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),
                    Forms\Components\DatePicker::make('date_left')
                        ->label('Date Left')
                        ->native(false)
                        ->nullable(),
                    Forms\Components\RichEditor::make('reason_for_leaving')
                        ->label('Reason for Leaving')
                        ->columnSpanFull()
                        ->nullable(),
                    Forms\Components\TextInput::make('records_url')
                        ->label('Supporting Records')
                        ->maxLength(2048)
                        ->url()
                        ->nullable(),
                ])
                ->columns(2),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('previous_school_name')
                    ->label('Previous School')
                    ->searchable()
                    ->formatStateUsing(static fn (?string $state): ?string => $state ? Str::of($state)->limit(60) : null)
                    ->tooltip(static fn (?string $state): ?string => $state),
                Tables\Columns\TextColumn::make('date_left')
                    ->label('Date Left')
                    ->date()
                    ->sortable(),
            ])
            ->defaultSort('date_left', 'desc')
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->recordActions([
                Tables\Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('previous_school_name')
                            ->label('Previous School'),
                        InfolistComponents\TextEntry::make('date_left')
                            ->label('Date Left')
                            ->date(),
                        InfolistComponents\TextEntry::make('reason_for_leaving')
                            ->label('Reason for Leaving')
                            ->html()
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('records_url')
                            ->label('Supporting Records')
                            ->url(fn (?string $state): ?string => $state)
                            ->openUrlInNewTab(),
                    ]),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (StudentTransferHistory $record): void {
                        $record->deleted_by = Auth::id();
                        $record->saveQuietly();
                    })
                    ->color('danger'),
            ])
            ->toolbarActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->before(static function ($records): void {
                            foreach ($records as $record) {
                                if ($record instanceof StudentTransferHistory) {
                                    $record->deleted_by = Auth::id();
                                    $record->saveQuietly();
                                }
                            }
                        }),
                ]),
            ]);
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['student_id'] = $this->ownerRecord->getKey();
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['student_id'] = $this->ownerRecord->getKey();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
