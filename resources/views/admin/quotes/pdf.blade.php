<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
@if($browserPreview ?? false)<meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow">@endif
    <title>{{ $quote->quote_number }} - Fiyat Teklifi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #222222; line-height: 1.45; }
        .header { border-bottom: 3px solid #C49A22; padding-bottom: 14px; margin-bottom: 20px; }
        .brand { font-size: 20px; font-weight: bold; color: #222222; }
        .tagline { font-size: 10px; color: #C49A22; text-transform: uppercase; letter-spacing: 1px; }
        .meta { width: 100%; margin-bottom: 18px; }
        .meta td { vertical-align: top; }
        .box { background: #F5F4F0; padding: 10px 14px; border: 1px solid #E5E3DC; }
        table.items { width: 100%; border-collapse: collapse; margin-top: 12px; }
        table.items th { background: #222222; color: #FFFFFF; padding: 8px; text-align: left; font-size: 11px; }
        table.items td { padding: 8px; border-bottom: 1px solid #E5E3DC; font-size: 11px; }
        .right { text-align: right; }
        .totals { width: 45%; margin-left: auto; margin-top: 16px; border-collapse: collapse; }
        .totals td { padding: 5px 8px; border-bottom: 1px solid #E5E3DC; }
        .grand { font-size: 14px; font-weight: bold; color: #C49A22; background: #F5F4F0; }
        .footer { margin-top: 30px; padding-top: 12px; border-top: 1px solid #E5E3DC; font-size: 10px; color: #666666; text-align: center; }
    @if($browserPreview ?? false)
@media screen { body { max-width:760px; padding:24px; margin:20px auto; background:white; box-shadow:0 2px 24px #ddd; overflow-wrap:anywhere; } html { background:#f5f4f0; } .preview-toolbar { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:24px; padding-bottom:12px; border-bottom:1px solid #ddd; } .preview-toolbar a,.preview-toolbar button { padding:10px 14px; border:0; background:#222; color:white; font:inherit; text-decoration:none; cursor:pointer; } } @media print { .preview-toolbar { display:none; } }
@endif
</style>
</head>
<body>
@if($browserPreview ?? false)<div class="preview-toolbar"><a href="{{ route('admin.quotes.show', $quote) }}">← Teklife dön</a><a href="{{ route('admin.quotes.pdf', $quote) }}">PDF indir</a><button onclick="window.print()">Yazdır</button></div>@endif
    <div class="header">
        <table style="width:100%">
            <tr>
                <td>
                    @if($logoData)<img src="{{ $logoData }}" alt="" style="max-width:150px; max-height:52px; margin-bottom:7px;">@endif
                    <div class="brand">{{ $settings['site_name'] ?? 'DÖRTYOL MERMER' }}</div>
                    <div class="tagline">{{ $settings['tagline'] ?? "1995'ten Bugüne Gelen Ustalık." }}</div>
                    <div style="font-size:10px; color:#666666; margin-top:4px;">
                        {{ $settings['address'] ?? '' }} | Tel: {{ $settings['phone'] ?? '' }}
                    </div>
                </td>
                <td class="right">
                    <div style="font-size:16px; font-weight:bold; color:#C49A22;">FİYAT TEKLİFİ</div>
                    <div><strong>Teklif No:</strong> {{ $quote->quote_number }}</div>
                    <div><strong>Tarih:</strong> {{ $quote->created_at->format('d.m.Y') }}</div>
                    @if($quote->validity_date)
                    <div><strong>Geçerlilik:</strong> {{ $quote->validity_date->format('d.m.Y') }}</div>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="box">
        <strong>SAYIN: {{ $quote->customer?->full_name }}</strong><br>
        Telefon: {{ $quote->customer?->phone }}
        @if($quote->customer?->address) | Adres: {{ $quote->customer->address }} @endif
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>Ürün / Hizmet</th>
                <th>Açıklama</th>
                <th class="right">Miktar</th>
                <th class="right">Birim Fiyat</th>
                <th class="right">Tutar</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quote->items ?? [] as $item)
            <tr>
                <td><strong>{{ $item['product'] }}</strong></td>
                <td>{{ $item['description'] ?? '-' }}</td>
                <td class="right">{{ $item['qty'] }} {{ $item['unit'] }}</td>
                <td class="right">{{ number_format($item['unit_price'], 2, ',', '.') }} ₺</td>
                <td class="right">{{ number_format($item['total'], 2, ',', '.') }} ₺</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr><td>Ara Toplam</td><td class="right">{{ number_format($quote->subtotal, 2, ',', '.') }} ₺</td></tr>
        @if($quote->discount_amount > 0)
        <tr><td>İndirim</td><td class="right">-{{ number_format($quote->discount_amount, 2, ',', '.') }} ₺</td></tr>
        @endif
        @if($quote->labor_cost > 0)
        <tr><td>İşçilik</td><td class="right">{{ number_format($quote->labor_cost, 2, ',', '.') }} ₺</td></tr>
        @endif
        @if($quote->installation_cost > 0)
        <tr><td>Montaj</td><td class="right">{{ number_format($quote->installation_cost, 2, ',', '.') }} ₺</td></tr>
        @endif
        @if($quote->shipping_cost > 0)
        <tr><td>Nakliye</td><td class="right">{{ number_format($quote->shipping_cost, 2, ',', '.') }} ₺</td></tr>
        @endif
        <tr><td>KDV (%{{ $quote->tax_rate }})</td><td class="right">{{ number_format($quote->tax_amount, 2, ',', '.') }} ₺</td></tr>
        <tr class="grand"><td>GENEL TOPLAM</td><td class="right">{{ number_format($quote->total, 2, ',', '.') }} ₺</td></tr>
    </table>

    <div style="margin-top:20px; font-size:11px;">
        @if($quote->payment_terms)<p><strong>Ödeme Koşulları:</strong> {{ $quote->payment_terms }}</p>@endif
        @if($quote->notes)<p><strong>Notlar:</strong> {{ $quote->notes }}</p>@endif
    </div>

    <div class="footer">
        Dörtyol Mermer — Kuruluş 1995 | Belgeli Ustalık & Atölyeden Doğrudan Üretim
    </div>
</body>
</html>
