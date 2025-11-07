<?php

namespace App\Filament\Admin\Clusters\Library\Resources;

use App\Filament\Admin\Clusters\Library\Library;
use App\Filament\Admin\Clusters\Library\Resources\LibraryBookResource\Pages;
use App\Models\Library\LibraryBook;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class LibraryBookResource extends Resource
{
    protected static ?string $model = LibraryBook::class;

    protected static ?string $modelLabel = 'Book';

    protected static ?string $pluralModelLabel = 'Books';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $cluster = Library::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Book Basics')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name_en')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\TextInput::make('isbn')
                            ->label('ISBN')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('number_of_pages')
                            ->label('Pages')
                            ->numeric()
                            ->minValue(1)
                            ->nullable(),
                        Forms\Components\TextInput::make('cover_page_url')
                            ->label('Cover URL')
                            ->maxLength(191)
                            ->url()
                            ->nullable(),
                    ]),
                Components\Section::make('Titles')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('title_en')
                            ->label('Title (EN)')
                            ->required()
                            ->maxLength(191),
                        Forms\Components\TextInput::make('title_ta_uni')
                            ->label('Title (TA Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('title_si_uni')
                            ->label('Title (SI Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('title_ta_ttf')
                            ->label('Title (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('title_si_ttf')
                            ->label('Title (SI TTF)')
                            ->maxLength(191),
                    ]),
                Components\Section::make('Authors')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('author_en')
                            ->label('Author (EN)')
                            ->required()
                            ->maxLength(191),
                        Forms\Components\TextInput::make('author_ta_uni')
                            ->label('Author (TA Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('author_si_uni')
                            ->label('Author (SI Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('author_ta_ttf')
                            ->label('Author (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('author_si_ttf')
                            ->label('Author (SI TTF)')
                            ->maxLength(191),
                    ]),
                Components\Section::make('Publisher')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('publisher_en')
                            ->label('Publisher (EN)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('publisher_ta_uni')
                            ->label('Publisher (TA Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('publisher_si_uni')
                            ->label('Publisher (SI Unicode)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('publisher_ta_ttf')
                            ->label('Publisher (TA TTF)')
                            ->maxLength(191),
                        Forms\Components\TextInput::make('publisher_si_ttf')
                            ->label('Publisher (SI TTF)')
                            ->maxLength(191),
                    ]),
                Components\Section::make('Summaries')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('summary_en')
                            ->label('Summary (EN)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('summary_ta_uni')
                            ->label('Summary (TA Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('summary_si_uni')
                            ->label('Summary (SI Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('summary_ta_ttf')
                            ->label('Summary (TA TTF)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('summary_si_ttf')
                            ->label('Summary (SI TTF)')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title_en')
                    ->label('Title (EN)')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('author_en')
                    ->label('Author (EN)')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('category.name_en')
                    ->label('Category')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('isbn')
                    ->label('ISBN')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('number_of_pages')
                    ->label('Pages')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('title_en')
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->relationship('category', 'name_en')
                    ->label('Category'),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete book')
                    ->modalDescription('This will remove the book and detach related copies.')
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
            'index' => Pages\ListLibraryBooks::route('/'),
            'create' => Pages\CreateLibraryBook::route('/create'),
            'edit' => Pages\EditLibraryBook::route('/{record}/edit'),
        ];
    }
}
