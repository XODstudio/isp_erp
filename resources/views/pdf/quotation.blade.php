<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Quotation {{ $order->order_number }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1e293b; }
        .header { border-bottom: 3px solid #0284c7; padding-bottom: 12px; margin-bottom: 20px; }
        .company { font-size: 18px; font-weight: bold; color: #0369a1; }
        .meta { width: 100%; margin-bottom: 20px; }
        .meta td { vertical-align: top; padding: 4px 0; }
        table.items { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.items th { background: #f1f5f9; text-align: left; padding: 8px; border-bottom: 2px solid #cbd5e1; }
        table.items td { padding: 8px; border-bottom: 1px solid #e2e8f0; }
        .text-right { text-align: right; }
        .total-box { width: 45%; margin-left: auto; }
        .total-box td { padding: 5px 8px; }
        .grand { font-size: 14px; font-weight: bold; background: #0284c7; color: #fff; }
        .footer { margin-top: 40px; font-size: 11px; color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company">PT. INTAN SELARAS PERTIWI (ISP)</div>
        <div>Facility Service • Cleaning Service • Pest Control • Security • Parking • Labour Supply</div>
        <div style="font-size: 10px; color: #64748b;">Jl. Raya Serpong, Perum Bona Sarana Indah Blok C.1, Cikokol, Kota Tangerang, Banten 15143</div>
    </div>

    <table class="meta">
        <tr>
            <td style="width: 60%;">
                <strong>Kepada Yth:</strong><br>
                {{ $order->customer_name }}<br>
                Telp/WA: {{ $order->customer_phone }}<br>
                Tipe Properti: {{ $order->property_type }} ({{ $order->branch }})
            </td>
            <td class="text-right">
                <strong style="font-size: 14px; color: #0284c7;">SURAT PENAWARAN HARGA</strong><br>
                No: <strong>{{ $order->order_number }}</strong><br>
                Tanggal: {{ $order->created_at->format('d M Y') }}<br>
                Rencana Kerja: {{ $order->scheduled_date ?? '-' }}
            </td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Deskripsi Layanan</th>
                <th>Volume</th>
                <th class="text-right">Tarif Satuan</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->service->name ?? 'Layanan ISP' }}</td>
                    <td>{{ $item->qty }} {{ $item->unit }}</td>
                    <td class="text-right">Rp {{ number_format($item->rate_snapshot, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="total-box">
        <tr>
            <td>Subtotal</td>
            <td class="text-right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
        </tr>
        @if($order->discount > 0)
            <tr>
                <td>Diskon ({{ $order->voucher_code }})</td>
                <td class="text-right">- Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
            </tr>
        @endif
        <tr class="grand">
            <td>TOTAL PENAWARAN</td>
            <td class="text-right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="footer">
        <strong>Catatan:</strong> Penawaran ini diterbitkan secara otomatis melalui sistem ISP Order Portal dan berlaku selama 14 hari sejak tanggal diterbitkan.
    </div>
</body>
</html>
