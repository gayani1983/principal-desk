<?php

namespace App\Filament\Admin\Clusters\DocumentManagement\Resources;

use App\Filament\Admin\Clusters\DocumentManagement\DocumentManagement as DocumentManagementCluster;
use App\Filament\Admin\Clusters\DocumentManagement\Resources\DocMinistryResource\Pages;
use App\Models\Document\DocMinistry;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class DocMinistryResource extends Resource
{
    protected static ?string $model = DocMinistry::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-building-office';

    public static function getCluster(): ?string
    {
        return DocumentManagementCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Document Ministries';
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            Components\Section::make('Ministry Details')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('ministry_name')
                        ->label('Name')
                        ->required()
                        ->maxLength(191),
                    Forms\Components\TextInput::make('ministry_code')
                        ->label('Code')
                        ->maxLength(32)
                        ->nullable(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ministry_name')
                    ->label('Name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('ministry_code')
                    ->label('Code')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('ministry_name')
            ->recordActions([
                Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('ministry_name')
                            ->label('Name'),
                        InfolistComponents\TextEntry::make('ministry_code')
                            ->label('Code'),
                    ]),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (DocMinistry $record): void {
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
                                if ($record instanceof DocMinistry) {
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
            'index' => Pages\ListDocMinistries::route('/'),
            'create' => Pages\CreateDocMinistry::route('/create'),
            'edit' => Pages\EditDocMinistry::route('/{record}/edit'),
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
