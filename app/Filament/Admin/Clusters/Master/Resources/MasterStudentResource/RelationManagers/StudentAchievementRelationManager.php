<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterStudentResource\RelationManagers;

use App\Models\Student\StudentAchievement;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class StudentAchievementRelationManager extends RelationManager
{
    protected static string $relationship = 'studentAchievements';

    protected static ?string $title = 'Achievements';

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make()
                ->schema([
                    Forms\Components\DatePicker::make('date_achieved')
                        ->label('Date Achieved')
                        ->native(false)
                        ->required(),
                    Forms\Components\Select::make('type')
                        ->label('Type')
                        ->native(false)
                        ->required()
                        ->options([
                            'Academic' => 'Academic',
                            'Sports' => 'Sports',
                            'Arts' => 'Arts',
                            'Leadership' => 'Leadership',
                            'Community Service' => 'Community Service',
                            'Other' => 'Other',
                        ]),
                    Forms\Components\TextInput::make('title')
                        ->label('Title')
                        ->required()
                        ->maxLength(191)
                        ->columnSpanFull(),
                    Forms\Components\RichEditor::make('description')
                        ->label('Description')
                        ->columnSpanFull()
                        ->nullable(),
                    Forms\Components\FileUpload::make('certificate_url')
                        ->label('Scanned Certificate/Award')
                        ->disk('public')
                        ->directory('certificates')
                        ->visibility('public')
                        ->preserveFilenames()
                        ->openable()
                        ->downloadable()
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
                Tables\Columns\TextColumn::make('date_achieved')
                    ->label('Date Achieved')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->colors([
                        'primary' => ['Academic', 'Leadership'],
                        'success' => ['Sports', 'Arts'],
                        'warning' => ['Community Service'],
                        'gray' => ['Other'],
                    ]),
                Tables\Columns\TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->formatStateUsing(static fn (?string $state): ?string => $state ? Str::of($state)->limit(60) : null)
                    ->tooltip(static fn (?string $state): ?string => $state),
            ])
            ->defaultSort('date_achieved', 'desc')
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->recordActions([
                Tables\Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('date_achieved')
                            ->label('Date Achieved')
                            ->date(),
                        InfolistComponents\TextEntry::make('type')
                            ->label('Type')
                            ->badge(),
                        InfolistComponents\TextEntry::make('title')
                            ->label('Title'),
                        InfolistComponents\TextEntry::make('description')
                            ->label('Description')
                            ->html()
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('certificate_url')
                            ->label('Scanned Certificate/Award')
                            ->url(fn (?string $state): ?string => $state)
                            ->openUrlInNewTab(),
                    ]),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (StudentAchievement $record): void {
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
                                if ($record instanceof StudentAchievement) {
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
