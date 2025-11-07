<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterStaffResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterStaffResource;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Response;
use Knp\Snappy\Pdf as SnappyPdf;

class ViewMasterStaff extends ViewRecord
{
    protected static string $resource = MasterStaffResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make()
                ->icon('heroicon-o-pencil-square'),

            Actions\Action::make('uploadPhoto')
                ->label('Upload Photo')
                ->icon('heroicon-o-photo')
                ->color('info')
                ->schema([
                    Forms\Components\FileUpload::make('photo')
                        ->label('Staff Photo')
                        ->image()
                        ->imageEditor()
                        ->imageEditorAspectRatios([
                            '1:1',
                            '4:3',
                            '16:9',
                        ])
                        ->imagePreviewHeight('250')
                        ->maxSize(5120)
                        ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/jpg', 'image/webp'])
                        ->disk('public')
                        ->directory('staff-photos')
                        ->visibility('public')
                        ->required(),
                ])
                ->action(function (array $data) {
                    $this->record->update([
                        'photo_url' => $data['photo'] ?? null,
                    ]);

                    $this->refreshFormData(['photo_url']);

                    \Filament\Notifications\Notification::make()
                        ->title('Photo uploaded successfully')
                        ->success()
                        ->send();
                }),

            Actions\Action::make('exportPdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->schema([
                    Components\Section::make('PDF Export Options')
                        ->schema([
                            Forms\Components\Select::make('paper_size')
                                ->label('Paper Size')
                                ->options([
                                    'a4' => 'A4',
                                    'letter' => 'Letter',
                                    'legal' => 'Legal',
                                    'a3' => 'A3',
                                ])
                                ->default('a4')
                                ->required()
                                ->native(false),

                            Forms\Components\Select::make('orientation')
                                ->label('Orientation')
                                ->options([
                                    'portrait' => 'Portrait',
                                    'landscape' => 'Landscape',
                                ])
                                ->default('portrait')
                                ->required()
                                ->native(false),

                            Forms\Components\Select::make('line_spacing')
                                ->label('Line Spacing')
                                ->options([
                                    '1' => 'Single',
                                    '1.15' => '1.15',
                                    '1.5' => '1.5',
                                    '2' => 'Double',
                                ])
                                ->default('1.5')
                                ->required()
                                ->native(false),

                            Forms\Components\CheckboxList::make('columns')
                                ->label('Select Columns to Include')
                                ->options([
                                    'photo' => 'Photo',
                                    'emp_no' => 'Employee No.',
                                    'nic_no' => 'NIC',
                                    'names' => 'Names (All Languages)',
                                    'email' => 'Email',
                                    'phone' => 'Phone',
                                    'gender' => 'Gender',
                                    'dob' => 'Date of Birth',
                                    'subject' => 'Appointed Subject',
                                    'appointment' => 'Type of Appointment',
                                    'status' => 'Status',
                                ])
                                ->default(['photo', 'emp_no', 'names', 'email', 'phone', 'gender', 'dob', 'subject', 'status'])
                                ->columns(2)
                                ->gridDirection('row')
                                ->required(),
                        ]),
                ])
                ->action(function (array $data) {
                    return $this->generatePdf($data);
                }),

            Actions\Action::make('exportExcel')
                ->label('Export Excel')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->schema([
                    Components\Section::make('Excel Export Options')
                        ->schema([
                            Forms\Components\CheckboxList::make('columns')
                                ->label('Select Columns to Include')
                                ->options([
                                    'emp_no' => 'Employee No.',
                                    'nic_no' => 'NIC',
                                    'first_name_en' => 'First Name (EN)',
                                    'last_name_en' => 'Last Name (EN)',
                                    'first_name_ta' => 'First Name (TA)',
                                    'last_name_ta' => 'Last Name (TA)',
                                    'first_name_si' => 'First Name (SI)',
                                    'last_name_si' => 'Last Name (SI)',
                                    'email' => 'Email',
                                    'phone' => 'Phone',
                                    'gender' => 'Gender',
                                    'dob' => 'Date of Birth',
                                    'subject' => 'Appointed Subject',
                                    'appointment' => 'Type of Appointment',
                                    'status' => 'Status',
                                    'photo_url' => 'Photo URL',
                                ])
                                ->default(['emp_no', 'first_name_en', 'last_name_en', 'email', 'phone', 'gender', 'subject', 'status'])
                                ->columns(2)
                                ->gridDirection('row')
                                ->required(),
                        ]),
                ])
                ->action(function (array $data) {
                    return $this->generateExcel($data);
                }),
        ];
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->schema([
                Components\Section::make('Staff Profile')
                    ->description('View staff member information')
                    ->icon('heroicon-o-user')
                    ->columns(3)
                    ->schema([
                        // Photo preview via Blade view
                        Components\View::make('filament.components.staff-photo-preview'),

                        Components\Grid::make(1)
                            ->schema([
                                Components\Html::make(fn ($record) => view('filament.components.text-display', [
                                    'value' => trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? '')) ?: 'N/A',
                                    'size' => 'large',
                                    'weight' => 'bold',
                                ])->render()),

                                Components\Text::make(fn ($record) => $record->emp_no ?? 'N/A'),

                                Components\Text::make(fn ($record) => $record->nic_no ?? 'N/A'),
                            ]),

                        Components\Grid::make(1)
                            ->schema([
                                Components\Html::make(fn ($record) => view('filament.components.status-badge', ['status' => $record->status, 'size' => 'xs'])->render()),

                                Components\Text::make(fn ($record) => $record->subject?->name_en ?? 'N/A'),

                                Components\Text::make(fn ($record) => ucfirst($record->gender ?? 'N/A')),
                            ]),
                    ])
                    ->collapsible()
                    ->columnSpanFull(),

                Components\Section::make('Personal Information')
                    ->icon('heroicon-o-identification')
                    ->columns(3)
                    ->schema([
                        Components\Text::make(fn ($record) => $record->dob ? $record->dob->format('d M Y') : 'N/A'),

                        Components\Text::make(fn ($record) => $record->dob ? \Carbon\Carbon::parse($record->dob)->age.' years' : 'N/A'),

                        Components\Text::make(fn ($record) => $record->type_of_appointment ?? 'N/A'),
                    ])
                    ->collapsible()
                    ->columnSpanFull(),

                Components\Section::make('Contact Information')
                    ->icon('heroicon-o-envelope')
                    ->columns(1)
                    ->schema([
                        Components\Html::make(fn ($record) => $record->email ? view('filament.components.copyable-link', ['value' => $record->email, 'type' => 'email'])->render() : 'N/A'),

                        Components\Html::make(fn ($record) => $record->phone ? view('filament.components.copyable-link', ['value' => $record->phone, 'type' => 'phone'])->render() : 'N/A'),
                    ])
                    ->collapsible()
                    ->columnSpanFull(),

                Components\Section::make('Names in Multiple Languages')
                    ->icon('heroicon-o-language')
                    ->columns(2)
                    ->schema([
                        Components\Text::make(fn ($record) => trim(($record->first_name_en ?? '').' '.($record->last_name_en ?? '')) ?: 'N/A'),

                        Components\Text::make(fn ($record) => trim(($record->first_name_ta ?? '').' '.($record->last_name_ta ?? '')) ?: 'N/A'),

                        Components\Text::make(fn ($record) => trim(($record->first_name_si ?? '').' '.($record->last_name_si ?? '')) ?: 'N/A'),

                        Components\Text::make(fn ($record) => trim(($record->first_name_ta_ttf ?? '').' '.($record->last_name_ta_ttf ?? '')) ?: 'N/A'),

                        Components\Text::make(fn ($record) => trim(($record->first_name_si_ttf ?? '').' '.($record->last_name_si_ttf ?? '')) ?: 'N/A'),
                    ])
                    ->collapsed()
                    ->columnSpanFull(),

                Components\Section::make('System Information')
                    ->icon('heroicon-o-clock')
                    ->columns(3)
                    ->schema([
                        Components\Text::make(fn ($record) => $record->created_at ? $record->created_at->format('d M Y, h:i A') : 'N/A'),

                        Components\Text::make(fn ($record) => $record->updated_at ? $record->updated_at->format('d M Y, h:i A') : 'N/A'),

                        Components\Text::make(fn ($record) => $record->deleted_at ? $record->deleted_at->format('d M Y, h:i A') : 'N/A')
                            ->visible(fn ($record) => $record->deleted_at !== null),
                    ])
                    ->collapsed()
                    ->columnSpanFull(),
            ]);
    }

    protected function generatePdf(array $data): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $record = $this->record;
        $columns = $data['columns'];

        $html = view('pdf.staff-profile-snappy', [
            'record' => $record,
            'columns' => $columns,
            'lineSpacing' => $data['line_spacing'],
        ])->render();

        // Try to use Snappy (wkhtmltopdf) for better Unicode support
        try {
            $binary = 'C:\Program Files\wkhtmltopdf\bin\wkhtmltopdf.exe'; // Windows default path
            if (! file_exists($binary)) {
                $binary = '/usr/local/bin/wkhtmltopdf'; // Linux path
            }

            $snappy = new SnappyPdf($binary);
            $snappy->setOption('page-size', ucfirst($data['paper_size']));
            $snappy->setOption('orientation', ucfirst($data['orientation']));
            $snappy->setOption('margin-top', 10);
            $snappy->setOption('margin-right', 10);
            $snappy->setOption('margin-bottom', 10);
            $snappy->setOption('margin-left', 10);
            $snappy->setOption('encoding', 'UTF-8');
            $snappy->setOption('enable-local-file-access', true);

            $pdfContent = $snappy->getOutputFromHtml($html);

            return Response::streamDownload(function () use ($pdfContent) {
                echo $pdfContent;
            }, 'staff-'.$record->emp_no.'-profile.pdf');

        } catch (\Exception $e) {
            // Fallback: stream the HTML as a download to satisfy StreamedResponse return type
            $filename = 'staff-'.$record->emp_no.'-profile.html';

            return Response::streamDownload(function () use ($html) {
                echo $html;
            }, $filename, ['Content-Type' => 'text/html; charset=UTF-8']);
        }
    }

    protected function generateExcel(array $data): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $record = $this->record;
        $columns = $data['columns'];

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="staff-'.$record->emp_no.'-profile.csv"',
        ];

        return Response::streamDownload(function () use ($record, $columns) {
            $output = fopen('php://output', 'w');

            // Header row
            $headers = [];
            foreach ($columns as $column) {
                $headers[] = ucwords(str_replace('_', ' ', $column));
            }
            fputcsv($output, $headers);

            // Data row
            $row = [];
            foreach ($columns as $column) {
                if ($column === 'subject') {
                    $row[] = $record->subject?->name_en ?? '';
                } elseif ($column === 'appointment') {
                    $row[] = $record->type_of_appointment ?? '';
                } elseif ($column === 'dob') {
                    $row[] = $record->dob ? $record->dob->format('Y-m-d') : '';
                } else {
                    $row[] = $record->{$column} ?? '';
                }
            }
            fputcsv($output, $row);

            fclose($output);
        }, 'staff-'.$record->emp_no.'-profile.csv', $headers);
    }
}
