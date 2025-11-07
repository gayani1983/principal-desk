<?php

namespace App\Filament\Admin\Clusters\DocumentManagement\Resources;

use App\Filament\Admin\Clusters\DocumentManagement\DocumentManagement as DocumentManagementCluster;
use App\Filament\Admin\Clusters\DocumentManagement\Resources\DocTagResource\Pages;
use App\Models\Document\DocTag;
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

class DocTagResource extends Resource
{
    protected static ?string $model = DocTag::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-tag';

    public static function getCluster(): ?string
    {
        return DocumentManagementCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Document Tags';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Tag Details')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('tag_name')
                        ->label('Name')
                        ->required()
                        ->maxLength(100),
                    Forms\Components\TextInput::make('slug')
                        ->label('Slug')
                        ->helperText('Leave blank to auto-generate from the name')
                        ->maxLength(120)
                        ->nullable(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tag_name')
                    ->label('Name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('tag_name')
            ->recordActions([
                Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('tag_name')
                            ->label('Name'),
                        InfolistComponents\TextEntry::make('slug')
                            ->label('Slug'),
                    ]),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (DocTag $record): void {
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
                                if ($record instanceof DocTag) {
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
            'index' => Pages\ListDocTags::route('/'),
            'create' => Pages\CreateDocTag::route('/create'),
            'edit' => Pages\EditDocTag::route('/{record}/edit'),
        ];
    }

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $data['slug'] = static::resolveSlug($data['slug'] ?? null, $data['tag_name'] ?? null);
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }

    public static function mutateFormDataBeforeSave(array $data): array
    {
        $data['slug'] = static::resolveSlug($data['slug'] ?? null, $data['tag_name'] ?? null);
        $data['updated_by'] = Auth::id();

        return $data;
    }

    protected static function resolveSlug(?string $slug, ?string $tagName): ?string
    {
        if (! empty($slug)) {
            return Str::slug($slug);
        }

        return $tagName ? Str::slug($tagName) : null;
    }
}
