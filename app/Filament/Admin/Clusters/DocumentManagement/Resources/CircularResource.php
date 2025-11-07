<?php

namespace App\Filament\Admin\Clusters\DocumentManagement\Resources;

use App\Filament\Admin\Clusters\DocumentManagement\DocumentManagement as DocumentManagementCluster;
use App\Filament\Admin\Clusters\DocumentManagement\Resources\CircularResource\Pages;
use App\Models\Document\Circular;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CircularResource extends Resource
{
    protected static ?string $model = Circular::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-document-text';

    public static function getCluster(): ?string
    {
        return DocumentManagementCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Circulars';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Circular Details')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('doc_type_id')
                        ->label('Document Type')
                        ->relationship('type', 'type_name')
                        ->required()
                        ->preload()
                        ->searchable(),
                    Forms\Components\TextInput::make('circular_code')
                        ->label('Circular Code')
                        ->required()
                        ->maxLength(64)
                        ->unique(table: 'circulars', column: 'circular_code', ignorable: fn (?Circular $record) => $record),
                    Forms\Components\DatePicker::make('date_issued')
                        ->label('Date Issued')
                        ->native(false)
                        ->required(),
                    Forms\Components\Select::make('is_amended')
                        ->label('Is Amended?')
                        ->options([
                            'no' => 'No',
                            'yes' => 'Yes',
                        ])
                        ->default('no')
                        ->native(false)
                        ->required(),
                    Forms\Components\TextInput::make('signed_by')
                        ->label('Signed By')
                        ->maxLength(191)
                        ->nullable(),
                    Forms\Components\Select::make('ministry_id')
                        ->label('Ministry')
                        ->relationship('ministry', 'ministry_name')
                        ->preload()
                        ->searchable()
                        ->nullable(),
                    Forms\Components\TextInput::make('source_url')
                        ->label('Source URL')
                        ->url()
                        ->maxLength(500)
                        ->columnSpanFull()
                        ->nullable(),
                ]),
            Components\Section::make('Titles')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('title_en')
                        ->label('Title (English)')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('title_ta_ui')
                        ->label('Title (Tamil - Unicode)')
                        ->maxLength(255)
                        ->nullable(),
                    Forms\Components\TextInput::make('title_si_ui')
                        ->label('Title (Sinhala - Unicode)')
                        ->maxLength(255)
                        ->nullable(),
                    Forms\Components\TextInput::make('title_ta_ttf')
                        ->label('Title (Tamil - TTF)')
                        ->maxLength(255)
                        ->nullable(),
                    Forms\Components\TextInput::make('title_si_ttf')
                        ->label('Title (Sinhala - TTF)')
                        ->maxLength(255)
                        ->nullable(),
                ]),
            Components\Section::make('Metadata')
                ->columns(2)
                ->schema([
                    Forms\Components\TagsInput::make('tags_for_search')
                        ->label('Search Keywords')
                        ->placeholder('Add keywords for quick search')
                        ->nullable()
                        ->columnSpanFull(),
                    Forms\Components\Select::make('tags')
                        ->label('Tags')
                        ->relationship('tags', 'tag_name')
                        ->preload()
                        ->searchable()
                        ->multiple()
                        ->placeholder('Attach tags to this circular')
                        ->columnSpanFull(),
                ]),
            Components\Section::make('Summary')
                ->schema([
                    Forms\Components\RichEditor::make('summary')
                        ->label('Summary / Notes')
                        ->columnSpanFull()
                        ->nullable(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('circular_code')
                    ->label('Circular Code')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('type.type_name')
                    ->label('Type')
                    ->badge()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('date_issued')
                    ->label('Date Issued')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('ministry.ministry_name')
                    ->label('Ministry')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('is_amended')
                    ->label('Amended')
                    ->badge()
                    ->colors([
                        'warning' => 'yes',
                        'gray' => 'no',
                    ])
                    ->formatStateUsing(fn (?string $state): ?string => $state ? Str::headline($state) : null),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('date_issued', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('doc_type_id')
                    ->label('Type')
                    ->relationship('type', 'type_name')
                    ->preload(),
                Tables\Filters\TernaryFilter::make('is_amended')
                    ->label('Amended')
                    ->trueLabel('Yes')
                    ->falseLabel('No')
                    ->placeholder('All')
                    ->queries(
                        fn ($query) => $query->where('is_amended', 'yes'),
                        fn ($query) => $query->where('is_amended', 'no'),
                    ),
            ])
            ->recordActions([
                Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('circular_code')
                            ->label('Circular Code'),
                        InfolistComponents\TextEntry::make('type.type_name')
                            ->label('Type'),
                        InfolistComponents\TextEntry::make('date_issued')
                            ->label('Date Issued')
                            ->date(),
                        InfolistComponents\TextEntry::make('ministry.ministry_name')
                            ->label('Ministry'),
                        InfolistComponents\TextEntry::make('is_amended')
                            ->label('Amended')
                            ->badge()
                            ->state(fn (Circular $record): string => Str::headline($record->is_amended)),
                        InfolistComponents\TextEntry::make('signed_by')
                            ->label('Signed By'),
                        InfolistComponents\TextEntry::make('source_url')
                            ->label('Source URL')
                            ->url(fn (?string $state): ?string => $state)
                            ->openUrlInNewTab(),
                        InfolistComponents\TextEntry::make('title_en')
                            ->label('Title (English)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('title_ta_ui')
                            ->label('Title (Tamil - Unicode)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('title_si_ui')
                            ->label('Title (Sinhala - Unicode)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('title_ta_ttf')
                            ->label('Title (Tamil - TTF)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('title_si_ttf')
                            ->label('Title (Sinhala - TTF)')
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('tags_for_search')
                            ->label('Search Keywords')
                            ->formatStateUsing(fn (?array $state): ?string => $state ? implode(', ', $state) : null)
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('tags')
                            ->label('Tags')
                            ->state(fn (Circular $record): ?string => $record->tags->pluck('tag_name')->implode(', ') ?: null)
                            ->columnSpanFull(),
                        InfolistComponents\TextEntry::make('summary')
                            ->label('Summary / Notes')
                            ->html()
                            ->columnSpanFull(),
                    ]),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (Circular $record): void {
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
                                if ($record instanceof Circular) {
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
            'index' => Pages\ListCirculars::route('/'),
            'create' => Pages\CreateCircular::route('/create'),
            'edit' => Pages\EditCircular::route('/{record}/edit'),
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
