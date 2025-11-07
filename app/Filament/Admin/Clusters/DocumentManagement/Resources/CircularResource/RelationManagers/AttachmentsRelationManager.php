<?php

namespace App\Filament\Admin\Clusters\DocumentManagement\Resources\CircularResource\RelationManagers;

use App\Models\Document\CircularAttachment;
use Filament\Forms;
use Filament\Infolists\Components as InfolistComponents;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttachmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'attachments';

    protected static ?string $title = 'Attachments';

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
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

    public function table(Table $table): Table
    {
        return $table
            ->columns([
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
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->recordActions([
                Tables\Actions\Action::make('download')
                    ->label('Download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn (CircularAttachment $record): ?string => $this->downloadAttachment($record))
                    ->visible(fn (CircularAttachment $record): bool => $this->attachmentHasUrl($record))
                    ->openUrlInNewTab(),
                Tables\Actions\ViewAction::make()
                    ->schema([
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
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->before(static function (CircularAttachment $record): void {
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
                                if ($record instanceof CircularAttachment) {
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
        $data['circular_id'] = $this->ownerRecord->getKey();
        $data['storage_disk'] = $data['storage_disk'] ?? 'public';
        $data = $this->populateFileMeta($data);
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['circular_id'] = $this->ownerRecord->getKey();
        $data['storage_disk'] = $data['storage_disk'] ?? 'public';
        $data = $this->populateFileMeta($data, false);
        $data['updated_by'] = Auth::id();

        return $data;
    }

    protected function populateFileMeta(array $data, bool $force = true): array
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
            $data['mime_type'] = $storage->mimeType($path) ?: $data['mime_type'] ?? null;
        }

        if ($force || empty($data['file_size'])) {
            $data['file_size'] = $storage->size($path);
        }

        if ($force || empty($data['checksum'])) {
            try {
                $data['checksum'] = md5($storage->get($path));
            } catch (\Throwable $exception) {
                // Ignore checksum errors (e.g. when streamed drivers are in use)
            }
        }

        return $data;
    }

    protected function downloadAttachment(CircularAttachment $record): ?string
    {
        $disk = $record->storage_disk ?? 'public';
        $path = $record->file_path;

        if (! $path || ! Storage::disk($disk)->exists($path)) {
            return null;
        }

        return Storage::disk($disk)->url($path);
    }

    protected function attachmentHasUrl(CircularAttachment $record): bool
    {
        $disk = $record->storage_disk ?? 'public';
        $path = $record->file_path;

        if (! $path || ! Storage::disk($disk)->exists($path)) {
            return false;
        }

        try {
            Storage::disk($disk)->url($path);

            return true;
        } catch (\Throwable $exception) {
            return false;
        }
    }
}
