<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Finans Raporu</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h1 { font-size: 16px; border-bottom: 2px solid #C49A22; padding-bottom: 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th { background: #222; color: #fff; padding: 6px; text-align: left; }
        td { padding: 6px; border-bottom: 1px solid #E5E3DC; }
        .right { text-align: right; }
    </style>
</head>
<body>
    @if($logoData)<img src="{{ $logoData }}" alt="" style="max-width:150px; max-height:52px;">@endif
    <h1>{{ $settings['site_name'] ?? 'Dörtyol Mermer' }} — Ön Muhasebe Finans Raporu ({{ $startDate->format('d.m.Y') }} - {{ $endDate->format('d.m.Y') }})</h1>
    <p><strong>Toplam Gelir:</strong> {{ number_format($totalIncome, 2, ',', '.') }} ₺ | <strong>Toplam Gider:</strong> {{ number_format($totalExpense, 2, ',', '.') }} ₺ | <strong>Fark:</strong> {{ number_format($totalIncome - $totalExpense, 2, ',', '.') }} ₺</p>
    <table>
        <thead>
            <tr><th>Tarih</th><th>Tür</th><th>Kategori</th><th>Açıklama</th><th>Ödeme Yöntemi</th><th class="right">Tutar</th></tr>
        </thead>
        <tbody>
            @foreach($transactions as $t)
            <tr>
                <td>{{ $t->date->format('d.m.Y') }}</td>
                <td>{{ $t->type === 'income' ? 'Gelir' : 'Gider' }}</td>
                <td>{{ $t->category?->name ?? '-' }}</td>
                <td>{{ $t->description }}</td>
                <td>{{ $t->payment_method_label }}</td>
                <td class="right">{{ number_format($t->amount, 2, ',', '.') }} ₺</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
