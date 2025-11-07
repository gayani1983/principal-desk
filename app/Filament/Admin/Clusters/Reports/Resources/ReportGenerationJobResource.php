<?php

namespace App\Filament\Admin\Clusters\Reports\Resources;

use App\Filament\Admin\Clusters\Reports\Reports;
use App\Filament\Admin\Clusters\Reports\Resources\ReportGenerationJobResource\Pages;
use App\Models\Report\ReportGenerationJob;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class ReportGenerationJobResource extends Resource
{
    protected static ?string $model = ReportGenerationJob::class;

    protected static ?string $cluster = Reports::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-clock';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Jobs';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Components\Section::make('Job Metadata')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('status')->disabled(),
                        Forms\Components\TextInput::make('engine')
                            ->label('Engine')
                            ->disabled(),
                        Forms\Components\TextInput::make('output_format')
                            ->label('Output')
                            ->disabled(),
                        Forms\Components\TextInput::make('priority')
                            ->numeric()
                            ->disabled(),
                        Forms\Components\TextInput::make('attempt_count')
                            ->label('Attempts')
                            ->numeric()
                            ->disabled(),
                        Forms\Components\Textarea::make('last_error')
                            ->label('Last Error')
                            ->rows(4)
                            ->disabled(),
                    ]),
                Components\Section::make('Timing')
                    ->columns(2)
                    ->schema([
                        Forms\Components\DateTimePicker::make('queued_at')->disabled(),
                        Forms\Components\DateTimePicker::make('started_at')->disabled(),
                        Forms\Components\DateTimePicker::make('completed_at')->disabled(),
                        Forms\Components\DateTimePicker::make('failed_at')->disabled(),
                        Forms\Components\DateTimePicker::make('expires_at')->disabled(),
                    ]),
                Components\Section::make('Storage')
                    ->schema([
                        Forms\Components\TextInput::make('storage_path')
                            ->label('Storage Path')
                            ->disabled(),
                        Forms\Components\TextInput::make('file_size_bytes')
                            ->label('File Size (bytes)')
                            ->numeric()
                            ->disabled(),
                        Forms\Components\TextInput::make('page_count')
                            ->label('Page Count')
                            ->numeric()
                            ->disabled(),
                    ]),
                Components\Section::make('Parameters')
                    ->schema([
                        Forms\Components\Textarea::make('request_params')
                            ->label('Request Params JSON')
                            ->rows(6)
                            ->disabled(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('definition.definition_code')
                    ->label('Definition')
                    ->badge()
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'success' => 'success',
                        'failed' => 'danger',
                        'processing' => 'warning',
                        'queued' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('engine')
                    ->label('Engine')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('output_format')
                    ->label('Format')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('queued_at')
                    ->label('Queued')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('completed_at')
                    ->label('Completed')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('attempt_count')
                    ->label('Attempts')
                    ->sortable(),
                Tables\Columns\TextColumn::make('requester.name')
                    ->label('Requested By')
                    ->toggleable()
                    ->searchable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'queued' => 'Queued',
                        'processing' => 'Processing',
                        'success' => 'Success',
                        'failed' => 'Failed',
                        'canceled' => 'Canceled',
                    ]),
                Tables\Filters\Filter::make('recent')
                    ->label('Last 7 Days')
                    ->query(fn ($query) => $query->where('queued_at', '>=', now()->subDays(7))),
            ])
            ->recordActions([
                Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReportGenerationJobs::route('/'),
            'view' => Pages\ViewReportGenerationJob::route('/{record}'),
        ];
    }
}
