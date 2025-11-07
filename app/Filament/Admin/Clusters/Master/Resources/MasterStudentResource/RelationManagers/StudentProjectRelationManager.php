<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterStudentResource\RelationManagers;

use App\Models\Student\StudentProject;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StudentProjectRelationManager extends RelationManager
{
    protected static string $relationship = 'studentProjects';

    protected static ?string $title = 'Projects';

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make()
                ->schema([
                    Forms\Components\TextInput::make('project_name')
                        ->label('Project Name')
                        ->required()
                        ->maxLength(191),
                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->native(false)
                        ->required()
                        ->options([
                            'In Progress' => 'In Progress',
                            'Completed' => 'Completed',
                            'On Hold' => 'On Hold',
                        ])
                        ->default('In Progress'),
                    Forms\Components\DatePicker::make('date_completed')
                        ->label('Date Completed')
                        ->native(false)
                        ->nullable(),
                    Forms\Components\TextInput::make('team_members')
                        ->label('Team Members')
                        ->maxLength(255)
                        ->nullable(),
                    Forms\Components\TextInput::make('project_url')
                        ->label('Project Link (GitHub, etc.)')
                        ->maxLength(2048)
                        ->url()
                        ->nullable(),
                    Forms\Components\RichEditor::make('description')
                        ->label('Description')
                        ->columnSpanFull()
                        ->nullable(),
                ])
                ->columns(2),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('project_name')
                    ->label('Project Name')
                    ->searchable()
                    ->formatStateUsing(static fn (?string $state): ?string => $state ? Str::of($state)->limit(60) : null)
                    ->tooltip(static fn (?string $state): ?string => $state),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'primary' => ['In Progress'],
                        'success' => ['Completed'],
                        'warning' => ['On Hold'],
                    ]),
                Tables\Columns\TextColumn::make('date_completed')
                    ->label('Date Completed')
                    ->date()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->recordActions([
                Tables\Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('project_name')
                            ->label('Project Name'),
                        InfolistComponents\TextEntry::make('status')
                            ->label('Status')
                            ->badge(),
                        InfolistComponents\TextEntry::make('date_completed')
                            ->label('Date Completed')
                            ->date(),
                        InfolistComponents\TextEntry::make('team_members')
                            ->label('Team Members'),
                        InfolistComponents\TextEntry::make('project_url')
                            ->label('Project Link')
                            ->url(fn (?string $state): ?string => $state)
                            ->openUrlInNewTab(),
                        InfolistComponents\TextEntry::make('description')
                            ->label('Description')
                            ->html()
                            ->columnSpanFull(),
                    ]),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (StudentProject $record): void {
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
                                if ($record instanceof StudentProject) {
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
