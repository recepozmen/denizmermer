<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransactionsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private Collection $transactions)
    {
    }

    public function collection(): Collection
    {
        return $this->transactions;
    }

    public function headings(): array
    {
        return [
            'Tarih',
            'Tür',
            'Kategori',
            'Açıklama',
            'Ödeme Yöntemi',
            'Müşteri',
            'Sipariş No',
            'Tahsilat / Kapora',
            'Tutar (TL)',
        ];
    }

    public function map($t): array
    {
        return [
            $t->date?->format('d.m.Y') ?? '',
            $t->type === 'income' ? 'Gelir' : 'Gider',
            $t->category?->name ?? '-',
            $t->description,
            $t->payment_method_label,
            $t->customer?->full_name ?? '-',
            $t->order?->order_number ?? '-',
            $t->is_deposit ? 'Kapora' : ($t->is_collection ? 'Tahsilat' : 'Genel'),
            (float) $t->amount,
        ];
    }
}
