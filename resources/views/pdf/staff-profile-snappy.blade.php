<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Staff Profile - {{ $record->emp_no }}</title>
    <style>
        @page {
            margin: 15mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Noto Sans', 'Noto Sans Tamil', 'Noto Sans Sinhala', Arial, sans-serif;
            font-size: 11pt;
            line-height: {{ $lineSpacing }};
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 4px solid #0D8ABC;
        }

        .header h1 {
            color: #0D8ABC;
            font-size: 28pt;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .header p {
            color: #666;
            font-size: 10pt;
        }

        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: table;
            width: 100%;
        }

        .photo-container {
            display: table-cell;
            width: 180px;
            vertical-align: middle;
            padding-right: 25px;
        }

        .photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        }

        .profile-info {
            display: table-cell;
            vertical-align: middle;
        }

        .profile-name {
            font-size: 24pt;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .profile-detail {
            font-size: 12pt;
            margin-bottom: 5px;
            opacity: 0.95;
        }

        .profile-detail strong {
            font-weight: 600;
        }

        .section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }

        .section-title {
            background-color: #0D8ABC;
            color: white;
            padding: 10px 15px;
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .info-row {
            border-bottom: 1px solid #e5e5e5;
        }

        .info-label {
            padding: 12px 15px;
            font-weight: bold;
            color: #555;
            width: 40%;
            background-color: #f8f9fa;
            vertical-align: top;
        }

        .info-value {
            padding: 12px 15px;
            color: #333;
            vertical-align: top;
        }

        .badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 10pt;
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
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #ddd;
            text-align: center;
            font-size: 9pt;
            color: #999;
        }

        .highlight {
            color: #0D8ABC;
            font-weight: bold;
            font-size: 13pt;
        }

        .contact-item {
            padding: 10px 0;
            font-size: 12pt;
        }

        .contact-icon {
            display: inline-block;
            width: 20px;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Staff Profile</h1>
        <p>Generated on {{ now()->format('d F Y, h:i A') }}</p>
    </div>

    <div class="profile-header">
        @if(in_array('photo', $columns) && $record->photo_url)
        <div class="photo-container">
            <img src="{{ public_path('storage/' . $record->photo_url) }}" alt="Staff Photo" class="photo">
        </div>
        @endif

        <div class="profile-info">
            <div class="profile-name">
                @if(in_array('names', $columns))
                    {{ trim(($record->first_name_en ?? '') . ' ' . ($record->last_name_en ?? '')) ?: 'N/A' }}
                @else
                    Staff Member
                @endif
            </div>
            @if(in_array('emp_no', $columns))
            <div class="profile-detail">
                <strong>Employee No:</strong> {{ $record->emp_no ?? 'N/A' }}
            </div>
            @endif
            @if(in_array('nic_no', $columns))
            <div class="profile-detail">
                <strong>NIC:</strong> {{ $record->nic_no ?? 'N/A' }}
            </div>
            @endif
            @if(in_array('status', $columns))
            <div class="profile-detail">
                <strong>Status:</strong>
                <span class="badge {{ $record->status === 'active' ? 'badge-success' : 'badge-danger' }}">
                    {{ ucfirst($record->status ?? 'N/A') }}
                </span>
            </div>
            @endif
        </div>
    </div>

    @if(in_array('names', $columns))
    <div class="section">
        <div class="section-title">📝 Full Names</div>
        <table class="info-table">
            @if($record->first_name_en || $record->last_name_en)
            <tr class="info-row">
                <td class="info-label">English</td>
                <td class="info-value">{{ trim(($record->first_name_en ?? '') . ' ' . ($record->last_name_en ?? '')) }}</td>
            </tr>
            @endif

            @if($record->first_name_ta || $record->last_name_ta)
            <tr class="info-row">
                <td class="info-label">தமிழ் (Tamil)</td>
                <td class="info-value">{{ trim(($record->first_name_ta ?? '') . ' ' . ($record->last_name_ta ?? '')) }}</td>
            </tr>
            @endif

            @if($record->first_name_si || $record->last_name_si)
            <tr class="info-row">
                <td class="info-label">සිංහල (Sinhala)</td>
                <td class="info-value">{{ trim(($record->first_name_si ?? '') . ' ' . ($record->last_name_si ?? '')) }}</td>
            </tr>
            @endif

            @if($record->first_name_ta_ttf || $record->last_name_ta_ttf)
            <tr class="info-row">
                <td class="info-label">Tamil (TTF)</td>
                <td class="info-value">{{ trim(($record->first_name_ta_ttf ?? '') . ' ' . ($record->last_name_ta_ttf ?? '')) }}</td>
            </tr>
            @endif

            @if($record->first_name_si_ttf || $record->last_name_si_ttf)
            <tr class="info-row">
                <td class="info-label">Sinhala (TTF)</td>
                <td class="info-value">{{ trim(($record->first_name_si_ttf ?? '') . ' ' . ($record->last_name_si_ttf ?? '')) }}</td>
            </tr>
            @endif
        </table>
    </div>
    @endif

    @if(in_array('gender', $columns) || in_array('dob', $columns))
    <div class="section">
        <div class="section-title">👤 Personal Information</div>
        <table class="info-table">
            @if(in_array('gender', $columns))
            <tr class="info-row">
                <td class="info-label">Gender</td>
                <td class="info-value">
                    <span class="badge {{ $record->gender === 'male' ? 'badge-info' : ($record->gender === 'female' ? 'badge-pink' : 'badge-info') }}">
                        {{ ucfirst($record->gender ?? 'N/A') }}
                    </span>
                </td>
            </tr>
            @endif

            @if(in_array('dob', $columns))
            <tr class="info-row">
                <td class="info-label">Date of Birth</td>
                <td class="info-value">{{ $record->dob ? $record->dob->format('d F Y') : 'N/A' }}</td>
            </tr>
            @endif

            @if(in_array('dob', $columns) && $record->dob)
            <tr class="info-row">
                <td class="info-label">Age</td>
                <td class="info-value">{{ \Carbon\Carbon::parse($record->dob)->age }} years old</td>
            </tr>
            @endif
        </table>
    </div>
    @endif

    @if(in_array('email', $columns) || in_array('phone', $columns))
    <div class="section">
        <div class="section-title">📧 Contact Information</div>
        <table class="info-table">
            @if(in_array('email', $columns) && $record->email)
            <tr class="info-row">
                <td class="info-label">📧 Email Address</td>
                <td class="info-value"><strong>{{ $record->email }}</strong></td>
            </tr>
            @endif

            @if(in_array('phone', $columns) && $record->phone)
            <tr class="info-row">
                <td class="info-label">📱 Phone Number</td>
                <td class="info-value"><strong>{{ $record->phone }}</strong></td>
            </tr>
            @endif
        </table>
    </div>
    @endif

    @if(in_array('subject', $columns) || in_array('appointment', $columns))
    <div class="section">
        <div class="section-title">💼 Employment Details</div>
        <table class="info-table">
            @if(in_array('subject', $columns))
            <tr class="info-row">
                <td class="info-label">Appointed Subject</td>
                <td class="info-value">{{ $record->subject?->name_en ?? 'N/A' }}</td>
            </tr>
            @endif

            @if(in_array('appointment', $columns))
            <tr class="info-row">
                <td class="info-label">Type of Appointment</td>
                <td class="info-value">{{ $record->type_of_appointment ?? 'N/A' }}</td>
            </tr>
            @endif
        </table>
    </div>
    @endif

    <div class="footer">
        <p><strong>This is a computer-generated document.</strong></p>
        <p>Generated at {{ now()->format('d F Y, h:i A') }} | Confidential Information</p>
    </div>
</body>
</html>
