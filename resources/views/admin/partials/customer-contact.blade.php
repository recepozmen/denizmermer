@php
    $raw = (string) $contactPhone;
    $digits = preg_replace("/\D/", "", $raw);
    if (str_starts_with($digits, "00")) $digits = substr($digits, 2);
    elseif (strlen($digits) === 11 && str_starts_with($digits, "0")) $digits = "90".substr($digits, 1);
    elseif (strlen($digits) === 10 && !str_starts_with(trim($raw), "+")) $digits = "90".$digits;
@endphp
@if(strlen($digits) >= 10 && strlen($digits) <= 15)
<span class="inline-flex flex-wrap gap-1.5 text-xs"><a href="tel:+{{ $digits }}" class="border border-[#E5E3DC] px-2 py-1 rounded-sm font-semibold">Ara</a><a href="https://wa.me/{{ $digits }}" target="_blank" rel="noopener noreferrer" class="bg-emerald-50 text-emerald-800 border border-emerald-200 px-2 py-1 rounded-sm font-semibold">WhatsApp</a></span>
@endif