<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking Report #{{ $booking->booking_id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            background: #eef1f2;
            color: #1b2325;
            font-family: Arial, sans-serif;
        }
        .report-shell {
            max-width: 920px;
            margin: 32px auto;
            background: #fff;
            border: 1px solid #dfe4e5;
            box-shadow: 0 12px 40px rgba(31, 44, 47, .12);
        }
        .report-header {
            display: flex;
            justify-content: space-between;
            gap: 24px;
            padding: 38px 42px 28px;
            border-bottom: 3px solid #c59b58;
        }
        .brand-name {
            margin: 0 0 4px;
            font-family: Georgia, serif;
            font-size: 30px;
            color: #192124;
        }
        .brand-tagline,
        .report-meta,
        .muted {
            color: #6d7779;
        }
        .report-meta { text-align: right; }
        .report-meta strong {
            display: block;
            color: #192124;
            font-size: 18px;
        }
        .report-body { padding: 32px 42px 42px; }
        .section-title {
            margin: 0 0 14px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #a47c40;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 24px;
            margin-bottom: 28px;
        }
        .info-item {
            padding: 14px 16px;
            background: #f7f8f8;
            border: 1px solid #edf0f0;
        }
        .info-item span {
            display: block;
            margin-bottom: 5px;
            color: #7b8587;
            font-size: 12px;
        }
        .info-item strong { font-size: 15px; }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        .summary-table th,
        .summary-table td {
            padding: 12px 14px;
            border-bottom: 1px solid #e7eaea;
        }
        .summary-table th {
            color: #7b8587;
            font-size: 12px;
            text-align: left;
        }
        .summary-total {
            display: flex;
            justify-content: flex-end;
            align-items: baseline;
            gap: 16px;
            padding-top: 8px;
        }
        .summary-total strong {
            font-size: 26px;
            color: #9d783f;
        }
        .notes {
            min-height: 54px;
            margin: 0;
            padding: 14px 16px;
            background: #fafafa;
            border-left: 3px solid #c59b58;
        }
        .report-actions {
            display: flex;
            justify-content: flex-end;
            max-width: 920px;
            margin: 18px auto 0;
        }
        .print-button {
            border: 0;
            border-radius: 6px;
            padding: 9px 16px;
            background: #192124;
            color: #fff;
        }
        @media (max-width: 700px) {
            .report-shell { margin: 0; }
            .report-header { padding: 28px 20px 22px; }
            .report-body { padding: 24px 20px 32px; }
            .info-grid { grid-template-columns: 1fr; }
        }
        @media print {
            body { background: #fff; }
            .report-shell {
                max-width: none;
                margin: 0;
                border: 0;
                box-shadow: none;
            }
            .report-actions { display: none; }
        }
    </style>
</head>
<body>
    @php
        $resortName = $settings->site_name ?? 'Ocean Resort';
        $resortTagline = $settings->tagline ?? 'Stay Better, Feel Home';
        $statusLabel = ucwords(str_replace('_', ' ', $booking->status));
    @endphp

    <div class="report-actions">
        <button type="button" class="print-button" onclick="window.print()">
            <i class="bi bi-printer me-1"></i> Print Report
        </button>
    </div>

    <main class="report-shell">
        <header class="report-header">
            <div>
                <h1 class="brand-name">{{ $resortName }}</h1>
                <div class="brand-tagline">{{ $resortTagline }}</div>
                @if ($settings?->address)
                    <div class="muted small mt-2">{{ $settings->address }}</div>
                @endif
            </div>
            <div class="report-meta">
                <span>Booking Report</span>
                <strong>#{{ $booking->booking_id }}</strong>
                <span>Generated {{ now()->format('M d, Y') }}</span>
            </div>
        </header>

        <div class="report-body">
            <h2 class="section-title">Guest and Stay Details</h2>
            <div class="info-grid">
                <div class="info-item">
                    <span>Guest Name</span>
                    <strong>{{ $booking->guest->guest_name }}</strong>
                </div>
                <div class="info-item">
                    <span>Room</span>
                    <strong>Room {{ $booking->room->room_number }} - {{ $booking->room->roomType->type_name }}</strong>
                </div>
                <div class="info-item">
                    <span>Check-in</span>
                    <strong>{{ $booking->check_in->format('M d, Y') }}</strong>
                </div>
                <div class="info-item">
                    <span>Check-out</span>
                    <strong>{{ $booking->check_out->format('M d, Y') }}</strong>
                </div>
                <div class="info-item">
                    <span>Duration</span>
                    <strong>{{ $booking->nights }} Night{{ $booking->nights > 1 ? 's' : '' }}</strong>
                </div>
                <div class="info-item">
                    <span>Status</span>
                    <strong>{{ $statusLabel }}</strong>
                </div>
            </div>

            <h2 class="section-title">Payment Summary</h2>
            <table class="summary-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Rate</th>
                        <th>Quantity</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $booking->room->roomType->type_name }}</td>
                        <td>${{ number_format($booking->room->roomType->price_per_night, 2) }}</td>
                        <td>{{ $booking->nights }} night{{ $booking->nights > 1 ? 's' : '' }}</td>
                        <td class="text-end">${{ number_format($booking->total_price, 2) }}</td>
                    </tr>
                </tbody>
            </table>
            <div class="summary-total">
                <span>Total Amount</span>
                <strong>${{ number_format($booking->total_price, 2) }}</strong>
            </div>

            <h2 class="section-title mt-4">Notes</h2>
            <p class="notes">{{ $booking->notes ?: 'No additional notes.' }}</p>
        </div>
    </main>
</body>
</html>
