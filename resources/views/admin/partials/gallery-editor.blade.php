@php
    $galleryText = old($urlField, implode("\n", $paths ?? []));
    $galleryInitial = array_values(array_filter(array_map('trim', explode("\n", (string) $galleryText))));
    $mediaOptions = \App\Models\MediaFile::where('type', 'image')->latest()->limit(100)->get()->map(fn($m) => ['url' => str_starts_with($m->path, '/') || str_starts_with($m->path, 'http') ? $m->url : '/storage/'.$m->path, 'name' => $m->name]);
@endphp
<section class="border border-[#E5E3DC] p-4 rounded-sm space-y-3" x-data="galleryEditor(@js($galleryInitial))">
    <h3 class="text-sm font-bold">Görsel galerisi</h3>
    <p class="text-xs text-[#666666]">İlk görsel kapak olarak kullanılır (ayrı kapak seçilmemişse). Görselleri sıralayabilir veya galeriden kaldırabilirsiniz.</p>
    <input type="hidden" name="{{ $urlField }}" value="{{ $galleryText }}" :value="items.join('\n')">
    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3">
        <template x-for="(url, index) in items" :key="index">
            <div class="border border-[#E5E3DC] rounded-sm overflow-hidden" @dragover.prevent @drop.prevent="move(dragIndex,index)">
                <img :src="safeImage(url)" alt="Galeri görseli" class="w-full aspect-[4/3] object-cover bg-[#F5F4F0]" referrerpolicy="no-referrer">
                <div class="flex flex-wrap gap-1 p-2 items-center text-xs">
                    <button type="button" draggable="true" @dragstart="dragIndex=index; $event.dataTransfer.setData('text/plain',index)" class="cursor-grab p-1" aria-label="Görseli sürükle">↕</button>
                    <button type="button" @click="move(index,index-1)" :disabled="index===0" class="border px-2 py-1 disabled:opacity-30" aria-label="Öne al">←</button>
                    <button type="button" @click="move(index,index+1)" :disabled="index===items.length-1" class="border px-2 py-1 disabled:opacity-30" aria-label="Arkaya al">→</button>
                    <button type="button" @click="items.splice(index,1)" class="text-red-700 ml-auto px-1 py-1">Kaldır</button>
                </div>
            </div>
        </template>
    </div>
    <div x-show="items.length===0" class="text-xs text-[#666666]">Henüz galeri görseli yok.</div>
    @if($mediaOptions->isNotEmpty())
    <div class="flex flex-wrap gap-2"><select x-model="library" aria-label="Medya kütüphanesinden seç" class="flex-1 border px-3 py-2 text-sm"><option value="">Medya kütüphanesinden seçin</option>@foreach($mediaOptions as $media)<option value="{{ $media['url'] }}">{{ $media['name'] }}</option>@endforeach</select><button type="button" @click="add(library); library=''" class="border px-3 py-2 text-xs font-bold">Ekle</button></div>
    @endif
    <label class="block text-xs font-bold">Yeni fotoğraf yükle (çoklu)</label>
    <input type="file" name="{{ $fileField }}[]" multiple accept="image/*" class="w-full text-xs">
    <details><summary class="text-xs cursor-pointer font-semibold">Bağlantı ile görsel ekle</summary><div class="flex flex-wrap gap-2 mt-2"><input x-model="newUrl" placeholder="/storage/... veya https://..." class="flex-1 border p-2 text-sm"><button type="button" @click="add(newUrl); if(!error) newUrl=''" class="border px-3 text-xs font-bold">Ekle</button></div></details>
    <p x-show="error" x-text="error" class="text-xs text-red-700" role="alert"></p>
</section>