<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <title>Invoice #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            color: #1c1917;
            background: #fff;
        }

        .container {
            padding: 48px 52px;
            max-width: 760px;
            margin: 0 auto;
        }

        /* ── Header ── */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            padding-bottom: 24px;
            border-bottom: 2px solid #4b7c3b;
        }

        .brand-label {
            font-size: 9px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #4b7c3b;
            margin-bottom: 6px;
        }

        .brand-name {
            font-size: 26px;
            font-weight: 800;
            color: #1c1917;
            letter-spacing: -0.5px;
            line-height: 1;
        }

        .brand-sub {
            font-size: 10px;
            color: #78716c;
            margin-top: 4px;
        }

        .invoice-meta {
            text-align: right;
        }

        .inv-num {
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #78716c;
            margin-bottom: 4px;
        }

        .inv-id {
            font-size: 22px;
            font-weight: 700;
            color: #1c1917;
        }

        .inv-date {
            font-size: 10px;
            color: #78716c;
            margin-top: 6px;
        }

        .badge {
            display: inline-block;
            margin-top: 10px;
            padding: 4px 12px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .badge-paid    { background: #deebd8; color: #4b7c3b; }
        .badge-partial { background: #fef9c3; color: #854d0e; }

        /* ── Info boxes ── */
        .two-col {
            display: flex;
            gap: 20px;
            margin-bottom: 28px;
        }

        .info-box {
            flex: 1;
            border: 1px solid #e7e5e4;
            padding: 16px 18px;
        }

        .info-box h4 {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #a8a29e;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid #f5f5f4;
        }

        .info-box p {
            font-size: 11px;
            color: #44403c;
            margin-bottom: 4px;
            line-height: 1.5;
        }

        .info-box p strong {
            color: #1c1917;
        }

        /* ── Tables ── */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 28px;
        }

        .table-section-header th {
            background: #4b7c3b;
            color: #fff;
            padding: 10px 14px;
            text-align: left;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .table-section-header th.right { text-align: right; }
        .table-section-header th.center { text-align: center; }

        .table-sub-header th {
            background: #f5f5f4;
            color: #78716c;
            padding: 8px 14px;
            text-align: left;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            border-bottom: 1px solid #e7e5e4;
        }

        .table-sub-header th.right { text-align: right; }
        .table-sub-header th.center { text-align: center; }

        td {
            padding: 11px 14px;
            border-bottom: 1px solid #f5f5f4;
            font-size: 11px;
            color: #44403c;
            vertical-align: top;
        }

        tr:last-child td { border-bottom: none; }

        td.right { text-align: right; }
        td.center { text-align: center; }
        td.mono { font-family: 'Courier New', monospace; }

        .item-sub {
            font-size: 9px;
            color: #a8a29e;
            margin-top: 2px;
        }

        /* ── Summary ── */
        .summary-wrap {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 28px;
        }

        .summary-table {
            width: 280px;
            border: 1px solid #e7e5e4;
        }

        .summary-table td {
            padding: 8px 16px;
            font-size: 11px;
            border-bottom: 1px solid #f5f5f4;
        }

        .summary-table tr:last-child td {
            border-bottom: none;
        }

        .summary-table .label { color: #78716c; }
        .summary-table .value { text-align: right; font-weight: 600; color: #1c1917; }

        .summary-table .row-total td {
            background: #4b7c3b;
            color: #fff;
            font-weight: 700;
            font-size: 13px;
            border-top: none;
            padding: 11px 16px;
        }

        .summary-table .row-total .value { color: #fff; }

        .summary-table .row-discount .label { color: #d97706; }
        .summary-table .row-discount .value { color: #d97706; }

        .summary-table .row-paid .value { color: #4b7c3b; }

        .summary-table .row-remaining .value-due  { color: #dc2626; }
        .summary-table .row-remaining .value-clear { color: #4b7c3b; }

        /* ── Footer ── */
        .footer {
            border-top: 1px solid #e7e5e4;
            padding-top: 20px;
            margin-top: 8px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .footer-left p {
            font-size: 9px;
            color: #a8a29e;
            line-height: 1.7;
            letter-spacing: 0.3px;
        }

        .footer-right {
            text-align: right;
        }

        .footer-right .footer-label {
            font-size: 9px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #a8a29e;
        }

        .footer-right .footer-brand {
            font-size: 16px;
            font-weight: 800;
            color: #4b7c3b;
            letter-spacing: -0.3px;
            margin-top: 2px;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
        }
    </style>
</head>
<body>

{{-- Print button (web view only) --}}
<div class="no-print" style="background:#4b7c3b;padding:12px 52px;display:flex;justify-content:flex-end;gap:10px;">
    <button onclick="window.print()"
            style="background:#fff;color:#4b7c3b;border:none;padding:8px 20px;font-size:11px;letter-spacing:2px;text-transform:uppercase;font-weight:700;cursor:pointer;">
        Print / Save PDF
    </button>
    <a href="{{ route('bookings.show', $booking) }}"
       style="color:#deebd8;font-size:11px;letter-spacing:2px;text-transform:uppercase;text-decoration:none;line-height:2.2;">
        ← Back
    </a>
</div>

<div class="container">

    {{-- ── Header ─────────────────────────────────────────────── --}}
    <div class="header">
        <div>
            <p class="brand-label">Property</p>
            <div class="brand-name">Jim's Residence</div>
            <div class="brand-sub">Property Management System</div>
        </div>
        <div class="invoice-meta">
            <div class="inv-num">Invoice</div>
            <div class="inv-id">#{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</div>
            <div class="inv-date">Printed: {{ now()->format('d M Y') }}</div>
            <span class="badge {{ $booking->is_fully_paid ? 'badge-paid' : 'badge-partial' }}">
                {{ $booking->is_fully_paid ? 'Fully Paid' : 'Partial Payment' }}
            </span>
        </div>
    </div>

    {{-- ── Guest & Stay Info ───────────────────────────────────── --}}
    <div class="two-col">
        <div class="info-box">
            <h4>Billed To</h4>
            <p><strong>{{ $booking->guest->full_name }}</strong></p>
            @if($booking->guest->ktp_number)
            <p>ID / KTP: {{ $booking->guest->ktp_number }}</p>
            @endif
            @if($booking->guest->phone)
            <p>Phone: {{ $booking->guest->phone }}</p>
            @endif
            @if($booking->guest->email)
            <p>{{ $booking->guest->email }}</p>
            @endif
            @if($booking->guest->address)
            <p>{{ $booking->guest->address }}</p>
            @endif
        </div>

        <div class="info-box">
            <h4>Stay Details</h4>
            <p>Room: <strong>{{ $booking->room->room_number }}</strong> — {{ $booking->room->roomType->name }}</p>
            <p>Duration: <strong>{{ $booking->duration_label }}</strong></p>
            <p>Check-in: <strong>{{ $booking->check_in->format('d M Y') }}</strong></p>
            <p>Check-out: <strong>{{ $booking->check_out->format('d M Y') }}</strong></p>
            <p>Status:
                <strong>{{ $booking->is_fully_paid ? 'Fully Paid' : 'Partial Payment' }}</strong>
            </p>
        </div>
    </div>

    {{-- ── Charges ─────────────────────────────────────────────── --}}
    <table>
        <thead>
            <tr class="table-section-header">
                <th>Description</th>
                <th class="right">Unit Rate</th>
                <th class="center">Qty</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    Room Rental — {{ $booking->room->room_number }} ({{ $booking->room->roomType->name }})
                    <div class="item-sub">
                        @php
                            $unitLabel = match($booking->duration_type) {
                                'daily'   => 'night',
                                'weekly'  => 'week',
                                default   => 'month',
                            };
                            $unitPrice = $booking->total_price / max(1, $booking->duration_value);
                        @endphp
                        {{ $booking->check_in->format('d M Y') }} — {{ $booking->check_out->format('d M Y') }}
                    </div>
                </td>
                <td class="right">Rp {{ number_format($unitPrice, 0, ',', '.') }}/{{ $unitLabel }}</td>
                <td class="center">{{ $booking->duration_value }}</td>
                <td class="right" style="font-weight:600;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
            </tr>

            @if($booking->discount_amount > 0)
            <tr>
                <td style="color:#d97706;">
                    Discount
                    <div class="item-sub">
                        @if($booking->discount_type === 'percentage')
                            {{ $booking->discount_value }}% off total price
                        @else
                            Fixed amount discount
                        @endif
                    </div>
                </td>
                <td class="right" style="color:#d97706;">—</td>
                <td class="center" style="color:#d97706;">—</td>
                <td class="right" style="color:#d97706;font-weight:600;">
                    − Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}
                </td>
            </tr>
            @endif
        </tbody>
    </table>

    {{-- ── Summary ─────────────────────────────────────────────── --}}
    <div class="summary-wrap">
        <table class="summary-table">
            <tr>
                <td class="label">Base Price</td>
                <td class="value">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
            </tr>

            @if($booking->discount_amount > 0)
            <tr class="row-discount">
                <td class="label">
                    Discount
                    @if($booking->discount_type === 'percentage')
                        ({{ $booking->discount_value }}%)
                    @else
                        (Fixed)
                    @endif
                </td>
                <td class="value">− Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label" style="font-weight:600;">Total after Discount</td>
                <td class="value">Rp {{ number_format($booking->final_price, 0, ',', '.') }}</td>
            </tr>
            @else
            <tr>
                <td class="label" style="font-weight:600;">Total</td>
                <td class="value">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
            </tr>
            @endif

            <tr class="row-paid">
                <td class="label">Paid</td>
                <td class="value">Rp {{ number_format($booking->total_paid, 0, ',', '.') }}</td>
            </tr>

            <tr class="row-remaining">
                <td class="label" style="font-weight:700;">Remaining Balance</td>
                <td class="value {{ $booking->remaining > 0 ? 'value-due' : 'value-clear' }}">
                    Rp {{ number_format($booking->remaining, 0, ',', '.') }}
                </td>
            </tr>

            <tr class="row-total">
                <td class="label">Grand Total</td>
                <td class="value">Rp {{ number_format($booking->final_price, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    {{-- ── Payment History ─────────────────────────────────────── --}}
    @if($booking->payments->isNotEmpty())
    <table>
        <thead>
            <tr class="table-section-header">
                <th colspan="4">Payment History</th>
            </tr>
            <tr class="table-sub-header">
                <th>Date</th>
                <th>Method</th>
                <th>Reference</th>
                <th class="right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($booking->payments as $p)
            <tr>
                <td>{{ $p->payment_date->format('d M Y') }}</td>
                <td>{{ $p->method_label }}</td>
                <td class="mono">{{ $p->reference_number ?? '—' }}</td>
                <td class="right" style="font-weight:600; color:{{ $p->amount < 0 ? '#dc2626' : '#4b7c3b' }}">
                    {{ $p->amount < 0 ? '−' : '+' }} Rp {{ number_format(abs($p->amount), 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    {{-- ── Footer ─────────────────────────────────────────────── --}}
    <div class="footer">
        <div class="footer-left">
            <p>This document was generated automatically by Jim's Residence Property Management System.</p>
            <p>Printed on {{ now()->format('d M Y, H:i') }} by {{ auth()->user()->name }}</p>
            <p style="margin-top:6px;">Thank you for staying with us.</p>
        </div>
        <div class="footer-right">
            <div class="footer-label">Property</div>
            <div class="footer-brand">Jim's Residence</div>
        </div>
    </div>

</div>
</body>
</html>