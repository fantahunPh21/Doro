<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1f2937; margin: 18px; }
        .header { border-bottom: 2px solid #047857; padding-bottom: 8px; margin-bottom: 14px; }
        .company { font-size: 15px; font-weight: bold; color: #047857; }
        .subtitle { font-size: 9px; color: #6b7280; margin-top: 2px; }
        .report-title { font-size: 13px; font-weight: bold; margin-top: 8px; color: #111827; }
        .meta { font-size: 9px; color: #4b5563; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #ecfdf5; color: #065f46; text-align: left; padding: 6px 7px; border: 1px solid #d1d5db; font-size: 9px; text-transform: uppercase; }
        td { padding: 5px 7px; border: 1px solid #e5e7eb; font-size: 9px; }
        tr:nth-child(even) td { background-color: #f9fafb; }
        .empty { text-align: center; padding: 18px; color: #6b7280; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company">{{ $companyName }}</div>
        <div class="subtitle">Awash Sebat, Afar Region &bull; Kazanchis, Addis Ababa &bull; Where Integrity Is Farmed</div>
        <div class="report-title">{{ $title }}</div>
        <div class="meta">Generated: {{ $generatedAt }}</div>
    </div>

    <table>
        <thead>
            <tr>
                @foreach($columns as $col)
                    <th>{{ $col }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($row as $cell)
                        <td>{{ $cell }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) }}" class="empty">No records found for the selected filters.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
