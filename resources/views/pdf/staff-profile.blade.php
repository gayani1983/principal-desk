<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Profile - {{ $record->emp_no }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11pt;
            line-height: {{ $lineSpacing }};
            color: #333;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #0D8ABC;
            padding-bottom: 15px;
        }

        .header h1 {
            color: #0D8ABC;
            font-size: 24pt;
            margin-bottom: 5px;
        }

        .header p {
            color: #666;
            font-size: 10pt;
        }

        .profile-container {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .photo-section {
            display: table-cell;
            width: 150px;
            vertical-align: top;
            padding-right: 20px;
        }

        .photo {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #0D8ABC;
        }

        .info-section {
            display: table-cell;
            vertical-align: top;
        }

        .section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }

        .section-title {
            background-color: #0D8ABC;
            color: white;
            padding: 8px 12px;
            font-size: 13pt;
            font-weight: bold;
            margin-bottom: 12px;
            border-radius: 3px;
        }

        .info-grid {
            display: table;
            width: 100%;
            border-collapse: collapse;
        }

        .info-row {
            display: table-row;
            border-bottom: 1px solid #e5e5e5;
        }

        .info-label {
            display: table-cell;
            padding: 8px 12px;
            font-weight: bold;
            color: #555;
            width: 35%;
            background-color: #f8f9fa;
        }

        .info-value {
            display: table-cell;
            padding: 8px 12px;
            color: #333;
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 9pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-success {
            background-color: #d4edda;
            color: #155724;
        }

        .badge-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        .badge-info {
            background-color: #d1ecf1;
            color: #0c5460;
        }

        .badge-pink {
            background-color: #f8d7e9;
            color: #6c1c45;
        }

        .footer {
            position: fixed;
            bottom: 20px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8pt;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        .highlight {
            font-size: 14pt;
            color: #0D8ABC;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Staff Profile</h1>
        <p>Generated on {{ now()->format('d M Y, h:i A') }}</p>
    </div>

    <div class="profile-container">
        @if(in_array('photo', $columns) && $record->photo_url)
        <div class="photo-section">
            <img src="{{ $record->photo_url }}" alt="Staff Photo" class="photo">
        </div>
        @endif

        <div class="info-section">
            <div class="section">
                <div class="info-grid">
                    @if(in_array('emp_no', $columns))
                    <div class="info-row">
                        <div class="info-label">Employee No.</div>
                        <div class="info-value highlight">{{ $record->emp_no ?? 'N/A' }}</div>
                    </div>
                    @endif

                    @if(in_array('nic_no', $columns))
                    <div class="info-row">
                        <div class="info-label">NIC Number</div>
                        <div class="info-value">{{ $record->nic_no ?? 'N/A' }}</div>
                    </div>
                    @endif

                    @if(in_array('status', $columns))
                    <div class="info-row">
                        <div class="info-label">Status</div>
                        <div class="info-value">
                            <span class="badge {{ $record->status === 'active' ? 'badge-success' : 'badge-danger' }}">
                                {{ ucfirst($record->status ?? 'N/A') }}
                            </span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if(in_array('names', $columns))
    <div class="section">
        <div class="section-title">Full Names</div>
        <div class="info-grid">
            @if($record->first_name_en || $record->last_name_en)
            <div class="info-row">
                <div class="info-label">English</div>
                <div class="info-value">{{ trim(($record->first_name_en ?? '') . ' ' . ($record->last_name_en ?? '')) }}</div>
            </div>
            @endif

            @if($record->first_name_ta || $record->last_name_ta)
            <div class="info-row">
                <div class="info-label">Tamil</div>
                <div class="info-value">{{ trim(($record->first_name_ta ?? '') . ' ' . ($record->last_name_ta ?? '')) }}</div>
            </div>
            @endif

            @if($record->first_name_si || $record->last_name_si)
            <div class="info-row">
                <div class="info-label">Sinhala</div>
                <div class="info-value">{{ trim(($record->first_name_si ?? '') . ' ' . ($record->last_name_si ?? '')) }}</div>
            </div>
            @endif

            @if($record->first_name_ta_ttf || $record->last_name_ta_ttf)
            <div class="info-row">
                <div class="info-label">Tamil (TTF)</div>
                <div class="info-value">{{ trim(($record->first_name_ta_ttf ?? '') . ' ' . ($record->last_name_ta_ttf ?? '')) }}</div>
            </div>
            @endif

            @if($record->first_name_si_ttf || $record->last_name_si_ttf)
            <div class="info-row">
                <div class="info-label">Sinhala (TTF)</div>
                <div class="info-value">{{ trim(($record->first_name_si_ttf ?? '') . ' ' . ($record->last_name_si_ttf ?? '')) }}</div>
            </div>
            @endif
        </div>
    </div>
    @endif

    <div class="section">
        <div class="section-title">Personal Information</div>
        <div class="info-grid">
            @if(in_array('gender', $columns))
            <div class="info-row">
                <div class="info-label">Gender</div>
                <div class="info-value">
                    <span class="badge {{ $record->gender === 'male' ? 'badge-info' : ($record->gender === 'female' ? 'badge-pink' : 'badge-info') }}">
                        {{ ucfirst($record->gender ?? 'N/A') }}
                    </span>
                </div>
            </div>
            @endif

            @if(in_array('dob', $columns))
            <div class="info-row">
                <div class="info-label">Date of Birth</div>
                <div class="info-value">{{ $record->dob ? $record->dob->format('d M Y') : 'N/A' }}</div>
            </div>
            @endif

            @if(in_array('dob', $columns) && $record->dob)
            <div class="info-row">
                <div class="info-label">Age</div>
                <div class="info-value">{{ \Carbon\Carbon::parse($record->dob)->age }} years</div>
            </div>
            @endif
        </div>
    </div>

    @if(in_array('email', $columns) || in_array('phone', $columns))
    <div class="section">
        <div class="section-title">Contact Information</div>
        <div class="info-grid">
            @if(in_array('email', $columns))
            <div class="info-row">
                <div class="info-label">Email</div>
                <div class="info-value">{{ $record->email ?? 'N/A' }}</div>
            </div>
            @endif

            @if(in_array('phone', $columns))
            <div class="info-row">
                <div class="info-label">Phone</div>
                <div class="info-value">{{ $record->phone ?? 'N/A' }}</div>
            </div>
            @endif
        </div>
    </div>
    @endif

    @if(in_array('subject', $columns) || in_array('appointment', $columns))
    <div class="section">
        <div class="section-title">Employment Details</div>
        <div class="info-grid">
            @if(in_array('subject', $columns))
            <div class="info-row">
                <div class="info-label">Appointed Subject</div>
                <div class="info-value">{{ $record->subject?->name_en ?? 'N/A' }}</div>
            </div>
            @endif

            @if(in_array('appointment', $columns))
            <div class="info-row">
                <div class="info-label">Type of Appointment</div>
                <div class="info-value">{{ $record->type_of_appointment ?? 'N/A' }}</div>
            </div>
            @endif
        </div>
    </div>
    @endif

    <div class="footer">
        <p>This is a computer-generated document. Generated at {{ now()->format('d M Y, h:i A') }}</p>
    </div>
</body>
</html>
