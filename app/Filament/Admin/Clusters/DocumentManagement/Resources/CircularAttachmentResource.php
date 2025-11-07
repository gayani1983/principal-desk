<?php

namespace App\Filament\Admin\Clusters\DocumentManagement\Resources;

use App\Filament\Admin\Clusters\DocumentManagement\DocumentManagement as DocumentManagementCluster;
use App\Filament\Admin\Clusters\DocumentManagement\Resources\CircularAttachmentResource\Pages;
use App\Models\Document\Circular;
use App\Models\Document\CircularAttachment;
use Filament\Actions;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CircularAttachmentResource extends Resource
{
    protected static ?string $model = CircularAttachment::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-paper-clip';

    public static function getCluster(): ?string
    {
        return DocumentManagementCluster::class;
    }

    public static function getNavigationLabel(): string
    {
        return 'Circular Attachments';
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
            Components\Section::make('Attachment Details')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('storage_disk')
                        ->label('Storage Disk')
                        ->options(static fn (): array => collect(config('filesystems.disks', []))
                            ->keys()
                            ->mapWithKeys(static fn (string $disk): array => [$disk => Str::headline($disk)])
                            ->all())
                        ->default('public')
                        ->required()
                        ->searchable(),
                    Forms\Components\FileUpload::make('file_path')
                        ->label('File')
                        ->directory('documents/circulars')
                        ->disk(fn (callable $get) => $get('storage_disk') ?? 'public')
                        ->preserveFilenames()
                        ->openable()
                        ->downloadable()
                        ->required(),
                    Forms\Components\TextInput::make('original_filename')
                        ->label('Original Filename')
                        ->maxLength(255)
                        ->nullable()
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('mime_type')
                        ->label('MIME Type')
                        ->maxLength(100)
                        ->nullable(),
                    Forms\Components\TextInput::make('file_size')
                        ->label('File Size (bytes)')
                        ->numeric()
                        ->nullable(),
                    Forms\Components\TextInput::make('checksum')
                        ->label('Checksum (MD5)')
                        ->maxLength(64)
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
                Tables\Columns\TextColumn::make('original_filename')
                    ->label('Filename')
                    ->formatStateUsing(fn (?string $state, CircularAttachment $record): string => $state ?: basename($record->file_path))
                    ->searchable(),
                Tables\Columns\TextColumn::make('storage_disk')
                    ->label('Disk')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('file_size')
                    ->label('Size')
                    ->formatStateUsing(fn (?int $state): ?string => $state ? number_format($state).' bytes' : null)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Uploaded')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('circular_id')
                    ->label('Circular')
                    ->relationship('circular', 'circular_code')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('storage_disk')
                    ->label('Disk')
                    ->options(static fn (): array => collect(config('filesystems.disks', []))
                        ->keys()
                        ->mapWithKeys(static fn (string $disk): array => [$disk => Str::headline($disk)])
                        ->all()),
            ])
            ->recordActions([
                Actions\Action::make('download')
                    ->label('Download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn (CircularAttachment $record): ?string => static::downloadAttachment($record))
                    ->visible(fn (CircularAttachment $record): bool => static::attachmentHasUrl($record))
                    ->openUrlInNewTab(),
                Actions\ViewAction::make()
                    ->schema([
                        InfolistComponents\TextEntry::make('circular.circular_code')
                            ->label('Circular Code'),
                        InfolistComponents\TextEntry::make('circular.title_en')
                            ->label('Title'),
                        InfolistComponents\TextEntry::make('original_filename')
                            ->label('Filename')
                            ->state(fn (CircularAttachment $record): ?string => $record->original_filename ?: basename($record->file_path)),
                        InfolistComponents\TextEntry::make('storage_disk')
                            ->label('Storage Disk')
                            ->badge(),
                        InfolistComponents\TextEntry::make('file_path')
                            ->label('File Path'),
                        InfolistComponents\TextEntry::make('mime_type')
                            ->label('MIME Type'),
                        InfolistComponents\TextEntry::make('file_size')
                            ->label('File Size')
                            ->formatStateUsing(fn (?int $state): ?string => $state ? number_format($state).' bytes' : null),
                        InfolistComponents\TextEntry::make('checksum')
                            ->label('Checksum (MD5)'),
                    ]),
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (CircularAttachment $record): void {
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
                                if ($record instanceof CircularAttachment) {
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
            'index' => Pages\ListCircularAttachments::route('/'),
            'create' => Pages\CreateCircularAttachment::route('/create'),
            'edit' => Pages\EditCircularAttachment::route('/{record}/edit'),
        ];
    }

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $data['storage_disk'] = $data['storage_disk'] ?? 'public';
        $data = static::populateFileMeta($data);
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }

    public static function mutateFormDataBeforeSave(array $data): array
    {
        $data['storage_disk'] = $data['storage_disk'] ?? 'public';
        $data = static::populateFileMeta($data, false);
        $data['updated_by'] = Auth::id();

        return $data;
    }

    protected static function populateFileMeta(array $data, bool $force = true): array
    {
        $disk = $data['storage_disk'] ?? 'public';
        $path = $data['file_path'] ?? null;

        if (! $path || ! Storage::disk($disk)->exists($path)) {
            return $data;
        }

        $storage = Storage::disk($disk);

        if ($force || empty($data['original_filename'])) {
            $data['original_filename'] = basename($path);
        }

        if ($force || empty($data['mime_type'])) {
            $data['mime_type'] = $storage->mimeType($path) ?: ($data['mime_type'] ?? null);
        }

        if ($force || empty($data['file_size'])) {
            $data['file_size'] = $storage->size($path);
        }

        if ($force || empty($data['checksum'])) {
            try {
                $data['checksum'] = md5($storage->get($path));
            } catch (\Throwable) {
                // Ignore checksum failures when streams are unavailable.
            }
        }

        return $data;
    }

    protected static function downloadAttachment(CircularAttachment $record): ?string
    {
        $disk = $record->storage_disk ?? 'public';
        $path = $record->file_path;

        if (! $path || ! Storage::disk($disk)->exists($path)) {
            return null;
        }

        return Storage::disk($disk)->url($path);
    }

    protected static function attachmentHasUrl(CircularAttachment $record): bool
    {
        $disk = $record->storage_disk ?? 'public';
        $path = $record->file_path;

        if (! $path || ! Storage::disk($disk)->exists($path)) {
            return false;
        }

        try {
            Storage::disk($disk)->url($path);

            return true;
        } catch (\Throwable) {
            return false;
        }
    }
}
