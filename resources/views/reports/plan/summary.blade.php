<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'Plan Summary Report' }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            color: #111827;
        }
        h1 {
            font-size: 20px;
            margin-bottom: 0.25in;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0.3in;
        }
        th, td {
            border: 1px solid #cbd5f5;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background: #e0f2fe;
            font-weight: 600;
        }
        .meta {
            margin-bottom: 0.25in;
        }
    </style>
</head>
<body>
    <h1>{{ $title ?? 'Plan Summary Report' }}</h1>

    <div class="meta">
        <strong>Generated:</strong> {{ now()->format('Y-m-d H:i') }}<br>
        @if (!empty($context['filters']))
            <strong>Filters:</strong>
            <ul>
                @foreach ($context['filters'] as $filter)
                    <li>{{ $filter['label'] ?? $filter['field'] }}: {{ $filter['value'] ?? '' }}</li>
                @endforeach
            </ul>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                @foreach ($columns as $column)
                    <th>{{ $column['label'] ?? $column['field'] }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($columns as $column)
                        <td>{{ data_get($row, $column['field']) }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) }}">No data available for the selected filters.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
