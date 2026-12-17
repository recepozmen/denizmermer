@extends('layouts.admin')

@section('title', $customer->exists ? 'Müşteri Düzenle' : 'Yeni Müşteri')
@section('page_title', $customer->exists ? 'Müşteri Düzenle: ' . $customer->full_name : 'Yeni Müşteri Kartı')

@section('content')
<form action="{{ $customer->exists ? route('admin.crm.update', $customer) : route('admin.crm.store') }}" method="POST" class="bg-white border border-[#E5E3DC] p-6 rounded-sm space-y-4 max-w-4xl">
    @csrf
    @if($customer->exists) @method('PUT') @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">Ad *</label>
            <input type="text" name="first_name" value="{{ old('first_name', $customer->first_name) }}" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Soyad *</label>
            <input type="text" name="last_name" value="{{ old('last_name', $customer->last_name) }}" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Telefon *</label>
            <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" required class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">E-posta</label>
            <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">İl</label>
            <input type="text" name="city" value="{{ old('city', $customer->city) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">İlçe</label>
            <input type="text" name="district" value="{{ old('district', $customer->district) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Müşteri Kaynağı</label>
            <input type="text" name="source" value="{{ old('source', $customer->source ?? 'Atölye Ziyareti') }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold mb-1">Açık Adres</label>
        <input type="text" name="address" value="{{ old('address', $customer->address) }}" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-bold mb-1">Talep Edilen Hizmet</label>
            <select name="service_interest" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                <option value="">Seçiniz</option>
                @foreach($services as $srv)
                    <option value="{{ $srv->name }}" @selected(old('service_interest', $customer->service_interest) === $srv->name)>{{ $srv->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">CRM Durumu</label>
            <select name="status" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                @foreach($statuses as $k => $lbl)
                    <option value="{{ $k }}" @selected(old('status', $customer->status) === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold mb-1">Sorumlu Personel</label>
            <select name="assigned_to" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">
                <option value="">Atanmadı</option>
                @foreach($staff as $st)
                    <option value="{{ $st->id }}" @selected(old('assigned_to', $customer->assigned_to) == $st->id)>{{ $st->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold mb-1">Ölçü ve Keşif Bilgileri</label>
        <textarea name="measurement_notes" rows="3" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">{{ old('measurement_notes', $customer->measurement_notes) }}</textarea>
    </div>

    <div>
        <label class="block text-xs font-bold mb-1">Özel Notlar</label>
        <textarea name="notes" rows="3" class="w-full px-3 py-2 border border-[#E5E3DC] rounded-sm text-sm">{{ old('notes', $customer->notes) }}</textarea>
    </div>

    <div class="flex justify-between pt-2">
        <a href="{{ route('admin.crm.index') }}" class="px-4 py-2 border border-[#E5E3DC] text-xs font-semibold rounded-sm">İptal</a>
        <button type="submit" class="px-6 py-2.5 bg-[#C49A22] text-white text-xs font-semibold rounded-sm">Kaydet</button>
    </div>
</form>
@endsection
