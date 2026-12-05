<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking Report #{{ $booking->booking_id }} - {{ $settings->site_name ?? 'Ocean Resort' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #172025;
            --muted: #6e797b;
            --line: #dde5e4;
            --paper: #ffffff;
            --cream: #f7f4ed;
            --gold: #b99254;
            --gold-light: #d9c6a4;
            --green: #2f6e5a;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: #edf1f1;
            color: var(--ink);
            font-family: "Manrope", Arial, sans-serif;
            font-size: 14px;
        }
        .report-actions {
            max-width: 920px;
            margin: 18px auto 12px;
            display: flex;
            justify-content: flex-end;
        }
        .print-button {
            border: 0;
            border-radius: 8px;
            padding: 10px 18px;
            background: var(--ink);
            color: #fff;
            font-weight: 700;
            box-shadow: 0 8px 20px rgba(23,32,37,.12);
        }
        .print-button:hover { background: #294044; }
        .report-shell {
            max-width: 920px;
            margin: 0 auto 32px;
            background: var(--paper);
            border: 1px solid #dfe5e4;
            box-shadow: 0 16px 44px rgba(31,44,47,.12);
        }
        .report-header {
            min-height: 154px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            padding: 32px 42px;
            border-bottom: 3px solid var(--gold);
        }
        .brand-lockup {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .brand-mark {
            width: 74px;
            height: 74px;
            flex: 0 0 74px;
            display: grid;
            place-items: center;
            border: 1px solid var(--gold-light);
            border-radius: 50%;
            color: var(--gold);
            background: #fcfbf8;
        }
        .brand-mark svg { width: 48px; height: 48px; }
        .brand-name {
            margin: 0;
            font-family: "Cormorant Garamond", Georgia, serif;
            font-size: 34px;
            line-height: 1;
            color: var(--ink);
        }
        .brand-tagline {
            margin-top: 7px;
            color: var(--gold);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .16em;
            text-transform: uppercase;
        }
        .report-meta {
            min-width: 176px;
            text-align: right;
        }
        .report-meta-label {
            display: block;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }
        .report-meta strong {
            display: block;
            margin: 5px 0 10px;
            font-family: "Cormorant Garamond", Georgia, serif;
            font-size: 28px;
        }
        .generated { color: var(--muted); font-size: 11px; }
        .report-body { padding: 34px 42px 38px; }
        .status-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 28px;
            padding: 12px 14px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #fbfcfc;
        }
        .status-row small {
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border-radius: 999px;
            padding: 7px 12px;
            background: #edf4f1;
            color: var(--green);
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .status-badge::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }
        .section-heading {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 0 14px;
            color: var(--ink);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .13em;
            text-transform: uppercase;
        }
        .section-heading::after {
            content: "";
            height: 1px;
            flex: 1;
            background: var(--line);
        }
        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 30px;
        }
        .detail-card {
            min-height: 82px;
            padding: 14px 16px;
            border: 1px solid var(--line);
            background: #fafbfb;
        }
        .detail-card label {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 6px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        .detail-card label i { color: var(--gold); font-size: 13px; }
        .detail-card strong {
            display: block;
            overflow-wrap: anywhere;
            font-size: 14px;
            line-height: 1.45;
        }
        .stay-grid {
            display: grid;
            grid-template-columns: 1fr 64px 1fr;
            align-items: center;
            margin-bottom: 30px;
            border: 1px solid var(--line);
            border-radius: 8px;
            overflow: hidden;
        }
        .stay-date {
            padding: 18px 20px;
            background: #fbfcfc;
        }
        .stay-date label {
            display: block;
            margin-bottom: 5px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
        }
        .stay-date strong {
            font-family: "Cormorant Garamond", Georgia, serif;
            font-size: 21px;
        }
        .nights {
            height: 100%;
            display: grid;
            place-items: center;
            text-align: center;
            background: var(--cream);
            color: #876839;
            font-size: 10px;
            font-weight: 800;
            line-height: 1.25;
            text-transform: uppercase;
        }
        .nights strong { display: block; font-size: 16px; }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .summary-table th {
            padding: 10px 12px;
            border-bottom: 1px solid #ccd6d4;
            color: var(--muted);
            font-size: 10px;
            letter-spacing: .08em;
            text-align: left;
            text-transform: uppercase;
        }
        .summary-table td {
            padding: 16px 12px;
            border-bottom: 1px solid var(--line);
        }
        .summary-table th:last-child,
        .summary-table td:last-child { text-align: right; }
        .summary-total {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 20px;
            margin: 4px 0 28px;
            padding: 14px 12px 14px 20px;
            background: var(--cream);
            border-left: 3px solid var(--gold);
        }
        .summary-total span {
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .summary-total strong {
            font-family: "Cormorant Garamond", Georgia, serif;
            font-size: 30px;
        }
        .notes {
            min-height: 64px;
            margin: 0 0 28px;
            padding: 16px;
            border: 1px solid var(--line);
            border-left: 3px solid var(--gold);
            color: #566163;
            line-height: 1.6;
        }
        .report-footer {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: end;
            gap: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--line);
        }
        .hotel-contact {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 18px;
            color: var(--muted);
            font-size: 11px;
        }
        .hotel-contact span { display: inline-flex; align-items: center; gap: 6px; }
        .hotel-contact i { color: var(--gold); }
        .thank-you {
            text-align: right;
            color: var(--muted);
            font-size: 11px;
        }
        .thank-you strong {
            display: block;
            margin-bottom: 3px;
            color: var(--ink);
            font-family: "Cormorant Garamond", Georgia, serif;
            font-size: 17px;
        }
        @media (max-width: 700px) {
            .report-actions { margin: 10px 12px; }
            .report-shell { margin: 0 12px 24px; }
            .report-header { align-items: flex-start; padding: 24px 20px; }
            .brand-mark { width: 58px; height: 58px; flex-basis: 58px; }
            .brand-mark svg { width: 38px; height: 38px; }
            .brand-name { font-size: 25px; }
            .report-meta { min-width: 130px; }
            .report-meta strong { font-size: 23px; }
            .report-body { padding: 24px 20px 28px; }
            .details-grid { grid-template-columns: 1fr; }
            .stay-grid { grid-template-columns: 1fr 54px 1fr; }
            .stay-date { padding: 14px 12px; }
            .stay-date strong { font-size: 17px; }
            .report-footer { grid-template-columns: 1fr; }
            .thank-you { text-align: left; }
        }
        @media print {
            @page { size: A4; margin: 12mm; }
            body { background: #fff; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .report-actions { display: none; }
            .report-shell {
                max-width: none;
                margin: 0;
                border: 0;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    @php
        $resortName = $settings->site_name ?? 'Ocean Resort';
        $resortTagline = $settings->tagline ?? 'Stay Better, Feel Home';
        $statusLabel = ucwords(str_replace('_', ' ', $booking->status));
        $roomRate = (float) ($booking->room->roomType->price_per_night ?? 0);
    @endphp

    <div class="report-actions">
        <button type="button" class="print-button" onclick="window.print()">
            <i class="bi bi-printer me-1"></i> Print / Save PDF
        </button>
    </div>

    <main class="report-shell">
        <header class="report-header">
            <div class="brand-lockup">
                <div class="brand-mark" aria-label="{{ $resortName }} logo">
                    <svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M8 38h32"/>
                        <path d="M11 34V20l13-9 13 9v14"/>
                        <path d="M17 34V22h14v12"/>
                        <path d="M21 22v12M27 22v12"/>
                        <path d="M7 20c3-4 6-4 9 0 3-4 6-4 9 0 3-4 6-4 9 0 3-4 6-4 8 0"/>
                    </svg>
                </div>
                <div>
                    <h1 class="brand-name">{{ $resortName }}</h1>
                    <div class="brand-tagline">{{ $resortTagline }}</div>
                </div>
            </div>
            <div class="report-meta">
                <span class="report-meta-label">Booking Report</span>
                <strong>#{{ $booking->booking_id }}</strong>
                <span class="generated">Generated {{ now()->format('M d, Y · h:i A') }}</span>
            </div>
        </header>

        <div class="report-body">
            <div class="status-row">
                <small>Reservation status</small>
                <span class="status-badge">{{ $statusLabel }}</span>
            </div>

            <h2 class="section-heading">Guest Information</h2>
            <div class="details-grid">
                <div class="detail-card">
                    <label><i class="bi bi-person"></i> Guest Name</label>
                    <strong>{{ $booking->guest->guest_name }}</strong>
                </div>
                <div class="detail-card">
                    <label><i class="bi bi-envelope"></i> Email Address</label>
                    <strong>{{ $booking->guest->email ?: 'Not provided' }}</strong>
                </div>
                <div class="detail-card">
                    <label><i class="bi bi-telephone"></i> Phone Number</label>
                    <strong>{{ $booking->guest->phone ?: 'Not provided' }}</strong>
                </div>
                <div class="detail-card">
                    <label><i class="bi bi-person-vcard"></i> ID / Document</label>
                    <strong>{{ $booking->guest->id_number ?: 'Not provided' }}</strong>
                </div>
            </div>

            <h2 class="section-heading">Stay Details</h2>
            <div class="stay-grid">
                <div class="stay-date">
                    <label>Check-in</label>
                    <strong>{{ $booking->check_in->format('M d, Y') }}</strong>
                </div>
                <div class="nights">
                    <span><strong>{{ $booking->nights }}</strong> Night{{ $booking->nights !== 1 ? 's' : '' }}</span>
                </div>
                <div class="stay-date">
                    <label>Check-out</label>
                    <strong>{{ $booking->check_out->format('M d, Y') }}</strong>
                </div>
            </div>
            <div class="details-grid">
                <div class="detail-card">
                    <label><i class="bi bi-door-open"></i> Room</label>
                    <strong>Room {{ $booking->room->room_number }}</strong>
                </div>
                <div class="detail-card">
                    <label><i class="bi bi-house-heart"></i> Accommodation</label>
                    <strong>{{ $booking->room->roomType->type_name }}</strong>
                </div>
            </div>

            <h2 class="section-heading">Payment Summary</h2>
            <table class="summary-table">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Nightly Rate</th>
                        <th>Quantity</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $booking->room->roomType->type_name }} · Room {{ $booking->room->room_number }}</td>
                        <td>${{ number_format($roomRate, 2) }}</td>
                        <td>{{ $booking->nights }} night{{ $booking->nights !== 1 ? 's' : '' }}</td>
                        <td>${{ number_format((float) $booking->total_price, 2) }}</td>
                    </tr>
                </tbody>
            </table>
            <div class="summary-total">
                <span>Total Amount</span>
                <strong>${{ number_format((float) $booking->total_price, 2) }}</strong>
            </div>

            <h2 class="section-heading">Notes &amp; Requests</h2>
            <p class="notes">{{ $booking->notes ?: 'No additional notes or special requests.' }}</p>

            <footer class="report-footer">
                <div class="hotel-contact">
                    @if ($settings?->address)
                        <span><i class="bi bi-geo-alt"></i>{{ $settings->address }}</span>
                    @endif
                    @if ($settings?->phone)
                        <span><i class="bi bi-telephone"></i>{{ $settings->phone }}</span>
                    @endif
                    @if ($settings?->email)
                        <span><i class="bi bi-envelope"></i>{{ $settings->email }}</span>
                    @endif
                </div>
                <div class="thank-you">
                    <strong>Thank you for choosing us</strong>
                    We look forward to welcoming you.
                </div>
            </footer>
        </div>
    </main>
</body>
</html>
