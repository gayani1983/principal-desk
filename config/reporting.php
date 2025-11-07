<?php

return [
    'storage_disk' => env('REPORTING_STORAGE_DISK', env('FILESYSTEM_DISK', 'local')),
    'storage_path' => env('REPORTING_STORAGE_PATH', 'reports/exports'),

    'snappy' => [
        'binary' => env('WKHTMLTOPDF_BINARY'),
        'timeout' => (int) env('REPORTING_SNAPPY_TIMEOUT', 60),
        'options' => [
            'encoding' => 'utf-8',
            'margin-top' => null,
            'margin-bottom' => null,
            'margin-left' => null,
            'margin-right' => null,
            'dpi' => 96,
        ],
    ],

    'dompdf' => [
        'paper' => env('REPORTING_DOMPDF_PAPER', 'a4'),
        'orientation' => env('REPORTING_DOMPDF_ORIENTATION', 'portrait'),
        'options' => [
            'isRemoteEnabled' => true,
            'isHtml5ParserEnabled' => true,
            'defaultFont' => env('REPORTING_DOMPDF_FONT'),
        ],
    ],
];
