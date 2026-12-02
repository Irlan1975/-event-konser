<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Tiket {{ $ticket->ticket_code }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: DejaVu Sans, sans-serif;
            background: #0b0916;
            color: #f4f4f5;
            padding: 24px;
        }
        .ticket {
            border: 1px solid #c6ff0033;
            border-radius: 18px;
            overflow: hidden;
        }
        .header {
            background: #c6ff00;
            color: #05040a;
            padding: 18px 22px;
        }
        .brand { font-size: 24px; font-weight: bold; letter-spacing: 2px; }
        .brand span { color: #05040a; }
        .subtitle { font-size: 9px; letter-spacing: 3px; text-transform: uppercase; margin-top: 2px; }
        .body { padding: 22px; }
        .concert { font-size: 26px; font-weight: bold; line-height: 1.1; margin: 0 0 6px; text-transform: uppercase; }
        .meta { font-size: 10px; color: #a1a1aa; margin-bottom: 14px; }
        .grid { width: 100%; border-collapse: collapse; }
        .grid td { vertical-align: top; padding: 0; }
        .qr { text-align: right; width: 150px; }
        .qr img { width: 140px; height: 140px; background: #fff; padding: 6px; border-radius: 8px; }
        .label { font-size: 8px; letter-spacing: 2px; color: #71717a; text-transform: uppercase; margin-bottom: 2px; }
        .value { font-size: 12px; font-weight: bold; margin-bottom: 12px; }
        .code { font-size: 14px; letter-spacing: 1px; color: #c6ff00; font-weight: bold; }
        .divider { border-top: 1px dashed #3f3f46; margin: 18px 0; }
        .footer { font-size: 9px; color: #71717a; line-height: 1.6; }
        .badge { display: inline-block; border: 1px solid #c6ff0066; color: #c6ff00; font-size: 8px; letter-spacing: 2px; padding: 3px 8px; border-radius: 20px; text-transform: uppercase; }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="header">
            <div class="brand">NEON<span>TIX</span></div>
            <div class="subtitle">E-Ticket Resmi · Jangan Bagikan QR Code Ini</div>
        </div>

        <div class="body">
            <span class="badge">{{ $category->name }}</span>
            <h1 class="concert">{{ $concert->title }}</h1>
            <p class="meta">
                {{ $concert->start_at->translatedFormat('l, d F Y') }} · {{ $concert->start_at->format('H:i') }} WIB<br>
                {{ $concert->venue }} — {{ $concert->address }}, {{ $concert->city }}
            </p>

            <table class="grid">
                <tr>
                    <td>
                        <div class="label">Nama Pemilik Tiket</div>
                        <div class="value">{{ $ticket->holder_name }}</div>

                        <div class="label">Kode Tiket</div>
                        <div class="code">{{ $ticket->ticket_code }}</div>
                    </td>
                    <td class="qr">
                        <img src="{{ $qr }}" alt="QR {{ $ticket->ticket_code }}">
                    </td>
                </tr>
            </table>

            <div class="divider"></div>

            <table class="grid">
                <tr>
                    <td>
                        <div class="label">Kode Pesanan</div>
                        <div class="value">{{ $order->order_code }}</div>
                    </td>
                    <td>
                        <div class="label">Harga</div>
                        <div class="value">Rp {{ number_format((float) $category->price, 0, ',', '.') }}</div>
                    </td>
                    <td>
                        <div class="label">Diterbitkan</div>
                        <div class="value">{{ $order->paid_at?->translatedFormat('d M Y, H:i') ?? '-' }} WIB</div>
                    </td>
                </tr>
            </table>

            <p class="footer">
                Tiket ini sah atas nama pemegang tiket di atas. Tunjukkan QR code kepada panitia di pintu masuk.
                QR hanya dapat dipindai satu kali. Dilarang memperjualbelikan tiket ini.
                Butuh bantuan? hubungi halo@neontix.id.
            </p>
        </div>
    </div>
</body>
</html>
