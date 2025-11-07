<?php

namespace App\Filament\Admin\Clusters\Library\Resources;

use App\Filament\Admin\Clusters\Library\Library;
use App\Filament\Admin\Clusters\Library\Resources\LibraryBookLendingResource\Pages;
use App\Models\Library\LibraryBookCopy;
use App\Models\Library\LibraryBookLending;
use App\Models\Library\LibraryMember;
use App\Models\MasterStaff;
use App\Models\MasterStudent;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class LibraryBookLendingResource extends Resource
{
    protected static ?string $model = LibraryBookLending::class;

    protected static ?string $modelLabel = 'Book Lending';

    protected static ?string $pluralModelLabel = 'Book Lendings';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-arrows-right-left';

    protected static ?string $cluster = Library::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Loan Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('book_copy_id')
                            ->label('Book Copy')
                            ->required()
                            ->searchable()
                            ->options(fn (): array => static::searchBookCopies())
                            ->getSearchResultsUsing(fn (string $search): array => static::searchBookCopies($search))
                            ->getOptionLabelUsing(fn ($value): ?string => static::formatBookCopyLabel($value)),
                        Forms\Components\Select::make('library_member_id')
                            ->label('Library Member')
                            ->required()
                            ->searchable()
                            ->options(fn (): array => static::searchMembers())
                            ->getSearchResultsUsing(fn (string $search): array => static::searchMembers($search))
                            ->getOptionLabelUsing(fn ($value): ?string => static::formatMemberLabel($value)),
                        Forms\Components\DateTimePicker::make('borrowed_date')
                            ->label('Borrowed At')
                            ->native(false)
                            ->seconds(false)
                            ->required(),
                        Forms\Components\DateTimePicker::make('due_date')
                            ->label('Due At')
                            ->native(false)
                            ->seconds(false)
                            ->required(),
                        Forms\Components\DateTimePicker::make('returned_date')
                            ->label('Returned At')
                            ->native(false)
                            ->seconds(false)
                            ->nullable()
                            ->helperText('Leave empty while the book is still on loan.'),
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
                Tables\Columns\TextColumn::make('bookCopy.accession_number')
                    ->label('Accession #')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('bookCopy.book.title_en')
                    ->label('Book Title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('member.member_type')
                    ->label('Member Type')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('member_name')
                    ->label('Member')
                    ->getStateUsing(fn (LibraryBookLending $record): ?string => static::formatMemberInstanceLabel($record->member))
                    ->toggleable(),
                Tables\Columns\TextColumn::make('borrowed_date')
                    ->label('Borrowed')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('due_date')
                    ->label('Due')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('returned_date')
                    ->label('Returned')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('borrowed_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('book_copy_id')
                    ->label('Book Copy')
                    ->relationship('bookCopy', 'accession_number'),
                Tables\Filters\SelectFilter::make('library_member_id')
                    ->label('Member')
                    ->options(static::searchMembers()),
                Tables\Filters\TernaryFilter::make('returned')
                    ->label('Returned')
                    ->trueLabel('Returned')
                    ->falseLabel('Outstanding')
                    ->queries(
                        true: fn (Builder $query): Builder => $query->whereNotNull('returned_date'),
                        false: fn (Builder $query): Builder => $query->whereNull('returned_date'),
                        blank: fn (Builder $query): Builder => $query,
                    ),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete lending record')
                    ->modalDescription('This will remove the lending history and detach related fines.')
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
            'index' => Pages\ListLibraryBookLendings::route('/'),
            'create' => Pages\CreateLibraryBookLending::route('/create'),
            'edit' => Pages\EditLibraryBookLending::route('/{record}/edit'),
        ];
    }

    /**
     * @return array<string, string>
     */
    protected static function searchBookCopies(string $search = ''): array
    {
        return LibraryBookCopy::query()
            ->with('book')
            ->when(
                blank($search),
                fn ($query) => $query->latest('id'),
                fn ($query) => $query
                    ->where('accession_number', 'like', "%{$search}%")
                    ->orWhereHas('book', fn ($subQuery) => $subQuery->where('title_en', 'like', "%{$search}%")),
            )
            ->limit(25)
            ->get()
            ->mapWithKeys(fn (LibraryBookCopy $copy): array => [
                (string) $copy->getKey() => static::formatBookCopyInstanceLabel($copy),
            ])
            ->filter()
            ->toArray();
    }

    protected static function formatBookCopyLabel(mixed $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $copy = LibraryBookCopy::with('book')->find($value);

        return static::formatBookCopyInstanceLabel($copy);
    }

    protected static function formatBookCopyInstanceLabel(?LibraryBookCopy $copy): ?string
    {
        if (! $copy) {
            return null;
        }

        return trim(Arr::join([
            $copy->accession_number,
            $copy->book?->title_en,
        ], ' · '));
    }

    /**
     * @return array<string, string>
     */
    protected static function searchMembers(string $search = ''): array
    {
        $results = Collection::make();

        if (blank($search)) {
            return LibraryMember::query()
                ->limit(25)
                ->get()
                ->mapWithKeys(fn (LibraryMember $member): array => [
                    (string) $member->getKey() => static::formatMemberInstanceLabel($member),
                ])
                ->filter()
                ->toArray();
        }

        $studentMatches = MasterStudent::query()
            ->where(function ($query) use ($search): void {
                $query
                    ->where('admission_no', 'like', "%{$search}%")
                    ->orWhere('first_name_en', 'like', "%{$search}%")
                    ->orWhere('last_name_en', 'like', "%{$search}%");
            })
            ->limit(25)
            ->get();

        if ($studentMatches->isNotEmpty()) {
            $members = LibraryMember::query()
                ->where('member_type', 'student')
                ->whereIn('member_id', $studentMatches->pluck('id'))
                ->get()
                ->keyBy('member_id');

            foreach ($studentMatches as $student) {
                $member = $members->get($student->id);

                if ($member) {
                    $results->put(
                        (string) $member->getKey(),
                        static::formatMemberInstanceLabel($member, $student),
                    );
                }
            }
        }

        $staffMatches = MasterStaff::query()
            ->where(function ($query) use ($search): void {
                $query
                    ->where('first_name_en', 'like', "%{$search}%")
                    ->orWhere('last_name_en', 'like', "%{$search}%")
                    ->orWhere('emp_no', 'like', "%{$search}%");
            })
            ->limit(25)
            ->get();

        if ($staffMatches->isNotEmpty()) {
            $members = LibraryMember::query()
                ->where('member_type', 'staff')
                ->whereIn('member_id', $staffMatches->pluck('id'))
                ->get()
                ->keyBy('member_id');

            foreach ($staffMatches as $staff) {
                $member = $members->get($staff->id);

                if ($member) {
                    $results->put(
                        (string) $member->getKey(),
                        static::formatMemberInstanceLabel($member, $staff),
                    );
                }
            }
        }

        if ($results->isEmpty()) {
            return LibraryMember::query()
                ->limit(25)
                ->get()
                ->mapWithKeys(fn (LibraryMember $member): array => [
                    (string) $member->getKey() => static::formatMemberInstanceLabel($member),
                ])
                ->filter()
                ->toArray();
        }

        return $results
            ->unique()
            ->take(50)
            ->filter()
            ->toArray();
    }

    protected static function formatMemberLabel(mixed $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $member = LibraryMember::find($value);

        return static::formatMemberInstanceLabel($member);
    }

    protected static function formatMemberInstanceLabel(?LibraryMember $member, MasterStudent|MasterStaff|null $resolved = null): ?string
    {
        if (! $member) {
            return null;
        }

        $resolved ??= $member->resolveMember();

        if (! $resolved) {
            return null;
        }

        return match ($member->member_type) {
            'student' => trim(Arr::join([
                $resolved->admission_no,
                $resolved->first_name_en,
                $resolved->last_name_en,
            ], ' ')),
            'staff' => trim(Arr::join([
                $resolved->emp_no,
                $resolved->first_name_en,
                $resolved->last_name_en,
            ], ' ')),
            default => null,
        };
    }
}
