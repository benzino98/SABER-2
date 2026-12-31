<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Central GRM Verification Register — {{ config('portal.state_name') }}</title>
    <style>
        body { font-family: sans-serif; color: #182B3A; margin: 24px; font-size: 12px; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        p.meta { color: #4A5B68; margin-top: 0; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #D9DEE2; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background: #F6F7F5; font-weight: bold; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 12px;">
        <button onclick="window.print()">Print / Save as PDF</button>
    </div>
    <h1>{{ config('portal.state_name') }} — Central GRM Verification Register</h1>
    <p class="meta">Generated: {{ now()->timezone(config('portal.display_timezone'))->format('d M Y H:i') }} ({{ config('portal.display_timezone') }}) &middot; Personal Contact Data: {{ $includePii ? 'Included (Authorised)' : 'Excluded' }}</p>

    <table>
        <thead>
            <tr>
                <th>Reference</th>
                @if ($includePii)
                    <th>Complainant Name</th>
                    <th>Contact</th>
                @endif
                <th>Date Received</th>
                <th>Issue Description</th>
                <th>Lead MDA</th>
                <th>Date Assigned</th>
                <th>Status</th>
                <th>Date Addressed</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $g)
                <tr>
                    <td>{{ $g->reference_number }}</td>
                    @if ($includePii)
                        <td>{{ $g->complainant_name }}</td>
                        <td>{{ $g->complainant_email ?? $g->complainant_phone }}</td>
                    @endif
                    <td>{{ $g->received_at?->timezone(config('portal.display_timezone'))->format('d M Y H:i') }}</td>
                    <td>{{ $g->issue_description }}</td>
                    <td>{{ $g->leadMda?->name ?? 'Central Triage' }}</td>
                    <td>{{ $g->assigned_at?->timezone(config('portal.display_timezone'))->format('d M Y H:i') ?? '—' }}</td>
                    <td>{{ $g->status->label() }}</td>
                    <td>{{ $g->addressed_at?->timezone(config('portal.display_timezone'))->format('d M Y H:i') ?? 'Pending' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
