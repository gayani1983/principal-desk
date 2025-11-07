<?php

namespace App\Filament\Admin\Clusters\Library\Resources;

use App\Filament\Admin\Clusters\Library\Library;
use App\Filament\Admin\Clusters\Library\Resources\LibraryFineResource\Pages;
use App\Models\Library\LibraryBookCopy;
use App\Models\Library\LibraryBookLending;
use App\Models\Library\LibraryFine;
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

class LibraryFineResource extends Resource
{
    protected static ?string $model = LibraryFine::class;

    protected static ?string $modelLabel = 'Library Fine';

    protected static ?string $pluralModelLabel = 'Library Fines';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-receipt-percent';

    protected static ?string $cluster = Library::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Fine Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('book_lending_id')
                            ->label('Lending Record')
                            ->required()
                            ->searchable()
                            ->options(fn (): array => static::searchLendings())
                            ->getSearchResultsUsing(fn (string $search): array => static::searchLendings($search))
                            ->getOptionLabelUsing(fn ($value): ?string => static::formatLendingLabel($value)),
                        Forms\Components\TextInput::make('fine_amount')
                            ->label('Fine Amount')
                            ->numeric()
                            ->rule('decimal:0,2')
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'pending' => 'Pending',
                                'paid' => 'Paid',
                                'waived' => 'Waived',
                            ])
                            ->required(),
                        Forms\Components\DateTimePicker::make('paid_date')
                            ->label('Paid At')
                            ->native(false)
                            ->seconds(false)
                            ->nullable()
                            ->helperText('Fill only after the fine is collected.'),
                    ]),
                Components\Section::make('Notes')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Textarea::make('notes_en')
                            ->label('Notes (EN)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_ta_uni')
                            ->label('Notes (TA Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_si_uni')
                            ->label('Notes (SI Unicode)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_ta_ttf')
                            ->label('Notes (TA TTF)')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('notes_si_ttf')
                            ->label('Notes (SI TTF)')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('lendingDescriptor')
                    ->label('Lending')
                    ->getStateUsing(fn (LibraryFine $record): ?string => static::formatLendingInstanceLabel($record->lending))
                    ->wrap(),
                Tables\Columns\TextColumn::make('fine_amount')
                    ->label('Amount')
                    ->money('LKR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('paid_date')
                    ->label('Paid At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'waived' => 'Waived',
                    ]),
                Tables\Filters\TernaryFilter::make('paid_flag')
                    ->label('Paid')
                    ->trueLabel('Paid only')
                    ->falseLabel('Unpaid only')
                    ->queries(
                        true: fn (Builder $query): Builder => $query->whereNotNull('paid_date'),
                        false: fn (Builder $query): Builder => $query->whereNull('paid_date'),
                        blank: fn (Builder $query): Builder => $query,
                    ),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete fine')
                    ->modalDescription('This will remove the fine record from the member history.')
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
            'index' => Pages\ListLibraryFines::route('/'),
            'create' => Pages\CreateLibraryFine::route('/create'),
            'edit' => Pages\EditLibraryFine::route('/{record}/edit'),
        ];
    }

    /**
     * @return array<string, string>
     */
    protected static function searchLendings(string $search = ''): array
    {
        return LibraryBookLending::query()
            ->with(['bookCopy.book', 'member'])
            ->when(
                blank($search),
                fn ($query) => $query->latest('borrowed_date'),
                fn ($query) => $query
                    ->where(function ($inner) use ($search): void {
                        $inner
                            ->whereHas('bookCopy', function ($copyQuery) use ($search): void {
                                $copyQuery
                                    ->where('accession_number', 'like', "%{$search}%")
                                    ->orWhereHas('book', fn ($bookQuery) => $bookQuery->where('title_en', 'like', "%{$search}%"));
                            })
                            ->orWhereHas('member', function ($memberQuery) use ($search): void {
                                $memberQuery
                                    ->where(function ($memberSubQuery) use ($search): void {
                                        $memberSubQuery
                                            ->where(function ($studentQuery) use ($search): void {
                                                $studentQuery
                                                    ->where('member_type', 'student')
                                                    ->whereIn(
                                                        'member_id',
                                                        MasterStudent::query()
                                                            ->select('id')
                                                            ->where('admission_no', 'like', "%{$search}%")
                                                            ->orWhere('first_name_en', 'like', "%{$search}%")
                                                            ->orWhere('last_name_en', 'like', "%{$search}%"),
                                                    );
                                            })
                                            ->orWhere(function ($staffQuery) use ($search): void {
                                                $staffQuery
                                                    ->where('member_type', 'staff')
                                                    ->whereIn(
                                                        'member_id',
                                                        MasterStaff::query()
                                                            ->select('id')
                                                            ->where('emp_no', 'like', "%{$search}%")
                                                            ->orWhere('first_name_en', 'like', "%{$search}%")
                                                            ->orWhere('last_name_en', 'like', "%{$search}%"),
                                                    );
                                            });
                                    });
                            });
                    }),
            )
            ->limit(25)
            ->get()
            ->mapWithKeys(fn (LibraryBookLending $lending): array => [
                (string) $lending->getKey() => static::formatLendingInstanceLabel($lending),
            ])
            ->filter()
            ->toArray();
    }

    protected static function formatLendingLabel(mixed $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        $lending = LibraryBookLending::with(['bookCopy.book', 'member'])->find($value);

        return static::formatLendingInstanceLabel($lending);
    }

    protected static function formatLendingInstanceLabel(?LibraryBookLending $lending): ?string
    {
        if (! $lending) {
            return null;
        }

        $copy = $lending->bookCopy;
        $member = $lending->member;

        $parts = [
            $copy ? static::formatBookCopyInstanceLabel($copy) : null,
            $member ? static::formatMemberInstanceLabel($member) : null,
            $lending->borrowed_date?->format('Y-m-d'),
        ];

        return trim(collect($parts)->filter()->implode(' | '));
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

    protected static function formatMemberInstanceLabel(?LibraryMember $member): ?string
    {
        if (! $member) {
            return null;
        }

        $resolved = $member->resolveMember();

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
