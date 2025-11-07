<?php

namespace App\Filament\Admin\Clusters\DocumentManagement\Resources;

use App\Filament\Admin\Clusters\DocumentManagement\DocumentManagement as DocumentManagementCluster;
use App\Filament\Admin\Clusters\DocumentManagement\Resources\DocLocationResource\Pages;
use App\Models\Document\Circular;
use App\Models\Document\DocLocation;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class DocLocationResource extends Resource
{
    protected static ?string $model = DocLocation::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-map-pin';

    public static function getCluster(): ?string
    {
        return DocumentManagementCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Document Locations';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Circular Reference')
                ->schema([
                    Forms\Components\Select::make('circular_id')
                        ->label('Circular')
                        ->relationship('circular', 'circular_code')
                        ->getOptionLabelFromRecordUsing(static fn (Circular $record): string => sprintf('%s - %s', $record->circular_code, $record->title_en ?? '-'))
                        ->searchable()
                        ->preload()
                        ->required(),
                ]),
            Components\Section::make('Storage Details')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('almirah_no')
                        ->label('Almirah No.')
                        ->required()
                        ->maxLength(50),
                    Forms\Components\TextInput::make('track_no')
                        ->label('Track No.')
                        ->maxLength(50)
                        ->nullable(),
                    Forms\Components\TextInput::make('shelf_label')
                        ->label('Shelf Label')
                        ->maxLength(50)
                        ->nullable(),
                    Forms\Components\Textarea::make('notes')
                        ->label('Notes')
                        ->maxLength(255)
                        ->nullable()
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('circular.circular_code')
                    ->label('Circular Code')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('circular.title_en')
                    ->label('Title')
                    ->limit(50)
                    ->tooltip(fn (?string $state): ?string => $state)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('almirah_no')
                    ->label('Almirah')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('track_no')
                    ->label('Track')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('shelf_label')
                    ->label('Shelf')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('notes')
                    ->label('Notes')
                    ->limit(40)
                    ->tooltip(fn (?string $state): ?string => $state),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('almirah_no')
            ->filters([
                Tables\Filters\SelectFilter::make('circular_id')
                    ->label('Circular')
                    ->relationship('circular', 'circular_code')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('circular.circular_code')
                            ->label('Circular Code'),
                        InfolistComponents\TextEntry::make('circular.title_en')
                            ->label('Title'),
                        InfolistComponents\TextEntry::make('almirah_no')
                            ->label('Almirah'),
                        InfolistComponents\TextEntry::make('track_no')
                            ->label('Track'),
                        InfolistComponents\TextEntry::make('shelf_label')
                            ->label('Shelf'),
                        InfolistComponents\TextEntry::make('notes')
                            ->label('Notes')
                            ->html()
                            ->columnSpanFull(),
                    ]),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (DocLocation $record): void {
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
                                if ($record instanceof DocLocation) {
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
            'index' => Pages\ListDocLocations::route('/'),
            'create' => Pages\CreateDocLocation::route('/create'),
            'edit' => Pages\EditDocLocation::route('/{record}/edit'),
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
