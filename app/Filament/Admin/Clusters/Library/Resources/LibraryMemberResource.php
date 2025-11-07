<?php

namespace App\Filament\Admin\Clusters\Library\Resources;

use App\Filament\Admin\Clusters\Library\Library;
use App\Filament\Admin\Clusters\Library\Resources\LibraryMemberResource\Pages;
use App\Models\Library\LibraryMember;
use App\Models\MasterStaff;
use App\Models\MasterStudent;
use Filament\Actions;
use Filament\Forms;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Arr;

class LibraryMemberResource extends Resource
{
    protected static ?string $model = LibraryMember::class;

    protected static ?string $modelLabel = 'Library Member';

    protected static ?string $pluralModelLabel = 'Library Members';

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $cluster = Library::class;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Member Details')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('member_type')
                            ->label('Member Type')
                            ->options([
                                'student' => 'Student',
                                'staff' => 'Staff',
                            ])
                            ->required()
                            ->live(),
                        Forms\Components\Select::make('member_id')
                            ->label('Member')
                            ->searchable()
                            ->disabled(fn (Get $get): bool => blank($get('member_type')))
                            ->getSearchResultsUsing(function (string $search, Get $get): array {
                                if (blank($get('member_type'))) {
                                    return [];
                                }

                                if ($get('member_type') === 'staff') {
                                    return MasterStaff::query()
                                        ->whereAny(['first_name_en', 'last_name_en'], 'like', "%{$search}%")
                                        ->limit(50)
                                        ->get()
                                        ->mapWithKeys(fn (MasterStaff $staff): array => [
                                            (string) $staff->getKey() => trim(Arr::join([
                                                $staff->first_name_en,
                                                $staff->last_name_en,
                                            ], ' ')),
                                        ])
                                        ->toArray();
                                }

                                return MasterStudent::query()
                                    ->whereAny([
                                        'first_name_en',
                                        'last_name_en',
                                        'admission_no',
                                    ], 'like', "%{$search}%")
                                    ->limit(50)
                                    ->get()
                                    ->mapWithKeys(fn (MasterStudent $student): array => [
                                        (string) $student->getKey() => trim(Arr::join([
                                            $student->admission_no,
                                            $student->first_name_en,
                                            $student->last_name_en,
                                        ], ' ')),
                                    ])
                                    ->toArray();
                            })
                            ->getOptionLabelUsing(function ($value, Get $get) {
                                if (blank($value) || blank($get('member_type'))) {
                                    return null;
                                }

                                if ($get('member_type') === 'staff') {
                                    $staff = MasterStaff::find($value);

                                    return $staff?->first_name_en.' '.$staff?->last_name_en;
                                }

                                $student = MasterStudent::find($value);

                                return match (true) {
                                    blank($student) => null,
                                    blank($student->admission_no) => trim(Arr::join([
                                        $student->first_name_en,
                                        $student->last_name_en,
                                    ], ' ')),
                                    default => trim(Arr::join([
                                        $student->admission_no,
                                        $student->first_name_en,
                                        $student->last_name_en,
                                    ], ' ')),
                                };
                            })
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'active' => 'Active',
                                'suspended' => 'Suspended',
                            ])
                            ->required(),
                        Forms\Components\DatePicker::make('joined_at')
                            ->label('Joined Date')
                            ->native(false)
                            ->displayFormat('Y-m-d'),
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
                Tables\Columns\TextColumn::make('member_type')
                    ->label('Type')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('member_id')
                    ->label('Member ID')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('joined_at')
                    ->label('Joined')
                    ->date()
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
                    ->options([
                        'active' => 'Active',
                        'suspended' => 'Suspended',
                    ]),
                Tables\Filters\SelectFilter::make('member_type')
                    ->options([
                        'student' => 'Student',
                        'staff' => 'Staff',
                    ]),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Delete library member')
                    ->modalDescription('This will remove the member and loan history associations.')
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
            'index' => Pages\ListLibraryMembers::route('/'),
            'create' => Pages\CreateLibraryMember::route('/create'),
            'edit' => Pages\EditLibraryMember::route('/{record}/edit'),
        ];
    }
}
