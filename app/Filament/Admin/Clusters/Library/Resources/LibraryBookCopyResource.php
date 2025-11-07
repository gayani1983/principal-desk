<?php

namespace App\Filament\Admin\Clusters\Library\Resources;

use App\Filament\Admin\Clusters\Library\Library;
use App\Filament\Admin\Clusters\Library\Resources\LibraryBookCopyResource\Pages;
use App\Models\Library\LibraryBookCopy;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class LibraryBookCopyResource extends Resource
{
    protected static ?string $model = LibraryBookCopy::class;

    protected static ?string $modelLabel = 'Book Copy';

    protected static ?string $pluralModelLabel = 'Book Copies';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $cluster = Library::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Copy Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('book_id')
                            ->label('Book')
                            ->relationship('book', 'title_en')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\TextInput::make('accession_number')
                            ->label('Accession Number')
                            ->required()
                            ->maxLength(100)
                            ->unique(ignoreRecord: true),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'available' => 'Available',
                                'borrowed' => 'Borrowed',
                                'damaged' => 'Damaged',
                                'lost' => 'Lost',
                                'reference_only' => 'Reference Only',
                            ])
                            ->required(),
                        Forms\Components\DatePicker::make('purchase_date')
                            ->label('Purchase Date')
                            ->native(false)
                            ->displayFormat('Y-m-d'),
                    ]),
                Components\Section::make('Acquisition Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('obtained_from_en')
                            ->label('Obtained From (EN)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('obtained_from_ta_uni')
                            ->label('Obtained From (TA Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('obtained_from_si_uni')
                            ->label('Obtained From (SI Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('obtained_from_ta_ttf')
                            ->label('Obtained From (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('obtained_from_si_ttf')
                            ->label('Obtained From (SI TTF)')
                            ->maxLength(191),
                    ]),
                Components\Section::make('Remarks')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('remarks_en')
                            ->label('Remarks (EN)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('remarks_ta_uni')
                            ->label('Remarks (TA Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('remarks_si_uni')
                            ->label('Remarks (SI Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('remarks_ta_ttf')
                            ->label('Remarks (TA TTF)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('remarks_si_ttf')
                            ->label('Remarks (SI TTF)')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('accession_number')
                    ->label('Accession #')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('book.title_en')
                    ->label('Book')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('purchase_date')
                    ->label('Purchased')
                    ->date()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('obtained_from_en')
                    ->label('Obtained From (EN)')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('accession_number')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'available' => 'Available',
                        'borrowed' => 'Borrowed',
                        'damaged' => 'Damaged',
                        'lost' => 'Lost',
                        'reference_only' => 'Reference Only',
                    ]),
                Tables\Filters\SelectFilter::make('book_id')
                    ->relationship('book', 'title_en')
                    ->label('Book'),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete book copy')
                    ->modalDescription('This will remove the copy and any lending history.')
                    ->color('danger'),
            ])
            ->toolbarActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListLibraryBookCopies::route('/'),
            'create' => Pages\CreateLibraryBookCopy::route('/create'),
            'edit' => Pages\EditLibraryBookCopy::route('/{record}/edit'),
        ];
    }
}
