<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Certificate;
use App\Models\Faq;
use App\Models\MediaFile;
use App\Models\PageSection;
use App\Models\Review;
use App\Models\SiteSetting;
use App\Support\SiteImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CmsController extends Controller
{
    public function sections()
    {
        $homeSections = PageSection::where('page', 'home')->orderBy('sort_order')->get();
        $aboutSections = PageSection::where('page', 'about')->orderBy('sort_order')->get();
        return view('admin.cms.sections', compact('homeSections', 'aboutSections'));
    }

    public function updateSection(Request $request, PageSection $section)
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'is_visible' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image_file')) {
            $path = SiteImage::store($request->file('image_file'), 'cms/sections');
            $validated['image'] = '/storage/' . $path;
        }

        $section->update([
            'title' => $validated['title'] ?? $section->title,
            'subtitle' => $validated['subtitle'] ?? $section->subtitle,
            'content' => $validated['content'] ?? $section->content,
            'image' => $validated['image'] ?? $section->image,
            'is_visible' => $request->has('is_visible') ? $request->boolean('is_visible') : $section->is_visible,
        ]);

        ActivityLog::record('cms_section_updated', $section);
        return back()->with('success', 'Bölüm içeriği güncellendi.');
    }

    public function toggleSection(PageSection $section)
    {
        $section->update(['is_visible' => !$section->is_visible]);
        ActivityLog::record('cms_section_toggled', $section);
        return back()->with('success', $section->is_visible ? 'Bölüm yayına alındı.' : 'Bölüm gizlendi.');
    }

    public function moveSection(Request $request, PageSection $section)
    {
        $direction = $request->input('direction', 'up');
        $sibling = PageSection::where('page', $section->page)
            ->where('sort_order', $direction === 'up' ? '<' : '>', $section->sort_order)
            ->orderBy('sort_order', $direction === 'up' ? 'desc' : 'asc')
            ->first();

        if ($sibling) {
            $oldOrder = $section->sort_order;
            $section->update(['sort_order' => $sibling->sort_order]);
            $sibling->update(['sort_order' => $oldOrder]);
        }

        return back()->with('success', 'Bölüm sıralaması güncellendi.');
    }

    public function settings()
    {
        $settings = SiteSetting::all()->groupBy('group');
        return view('admin.cms.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'logo_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,gif,bmp', 'max:2048', 'dimensions:max_width=4096,max_height=4096'],
            'favicon_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,gif,bmp', 'max:1024', 'dimensions:max_width=1024,max_height=1024'],
            'header_menu' => ['nullable', 'json'],
            'postal_code' => ['nullable', 'regex:/^\d{5}$/'],
            'location_latitude' => ['nullable', 'required_with:location_longitude', 'numeric', 'between:-90,90'],
            'location_longitude' => ['nullable', 'required_with:location_latitude', 'numeric', 'between:-180,180'],
            'location_plus_code' => ['nullable', 'string', 'max:80'],
            'location_directions' => ['nullable', 'string', 'max:500'],
            'seo_title' => ['nullable', 'string', 'max:160'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'primary_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'bg_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'surface_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'text_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);
        if ($request->filled('header_menu')) {
            $menu = json_decode($request->input('header_menu'), true);
            if (!is_array($menu) || !array_is_list($menu) || collect($menu)->contains(fn ($item) => !is_array($item) || !isset($item['label'], $item['url']) || !is_string($item['label']) || trim($item['label']) === '' || !is_string($item['url']) || !(str_starts_with($item['url'], '/') && !str_starts_with($item['url'], '//') || preg_match('~^https?://~i', $item['url'])))) {
                return back()->withErrors(['header_menu' => 'Menü, geçerli etiket ve bağlantılardan oluşan bir JSON listesi olmalıdır.'])->withInput();
            }
        }
        $inputs = $request->only(['site_name', 'tagline', 'founded_year', 'primary_color', 'bg_color', 'surface_color', 'text_color', 'footer_about', 'phone', 'whatsapp_number', 'email', 'whatsapp_default_message', 'whatsapp_color', 'phone_color', 'show_whatsapp_btn', 'show_phone_btn', 'address', 'working_hours', 'postal_code', 'location_latitude', 'location_longitude', 'location_plus_code', 'location_directions', 'google_maps_url', 'google_maps_embed', 'instagram_url', 'facebook_url', 'youtube_url', 'header_menu', 'seo_title', 'seo_description', 'seo_keywords', 'google_analytics_id', 'google_site_verification', 'meta_pixel_id', 'kvkk_text']);

        // Store uploads first; never save a broken /storage/ URL on failure.
        $brandPaths = [];
        foreach (['logo_file' => 'logo_path', 'favicon_file' => 'favicon_path'] as $input => $key) {
            if ($request->hasFile($input)) {
                $path = $request->file($input)->store('cms/brand', 'public');
                if (!$path) return back()->withErrors([$input => 'Dosya kaydedilemedi. Depolama izinlerini kontrol edin.'])->withInput();
                $brandPaths[$key] = '/storage/' . $path;
            }
        }

        foreach ($inputs as $key => $value) {
            if (is_array($value)) {
                $value = json_encode($value, JSON_UNESCAPED_UNICODE);
            }
            $setting = SiteSetting::where('key', $key)->first();
            if ($setting) {
                $setting->update(['value' => $value]);
            }
        }

        // Boolean checkboxes not present when unchecked
        foreach (['show_whatsapp_btn', 'show_phone_btn'] as $boolKey) {
            if ($request->has('contact_form_submitted')) {
                SiteSetting::setValue($boolKey, $request->boolean($boolKey) ? '1' : '0');
            }
        }

        foreach ($brandPaths as $key => $path) SiteSetting::setValue($key, $path);

        ActivityLog::record('site_settings_updated');
        return back()->with('success', 'Site ayarları kaydedildi.');
    }

    public function media()
    {
        $files = MediaFile::latest()->paginate(24);
        return view('admin.cms.media', compact('files'));
    }

    public function uploadMedia(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,svg,pdf', 'max:8192'],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ], [
            'file.required' => 'Lütfen bir dosya seçiniz.',
            'file.mimes' => 'Desteklenen dosya formatları: jpg, png, webp, svg, pdf.',
        ]);

        $file = $request->file('file');
        $path = SiteImage::store($file, 'media', 'file');

        $media = MediaFile::create([
            'name' => $file->getClientOriginalName(),
            'path' => $path,
            'disk' => 'public',
            'mime_type' => $file->getMimeType(),
            'type' => str_starts_with((string) $file->getMimeType(), 'image') ? 'image' : 'document',
            'size' => $file->getSize(),
            'alt_text' => $request->input('alt_text'),
            'uploaded_by' => Auth::id(),
        ]);

        ActivityLog::record('media_uploaded', $media);
        return back()->with('success', 'Dosya medya kütüphanesine yüklendi.');
    }

    public function deleteMedia(MediaFile $media)
    {
        if (Storage::disk('public')->exists($media->path)) {
            Storage::disk('public')->delete($media->path);
        }
        if (preg_match('~\Amedia/[A-Za-z0-9_-]+\.(?:png|jpe?g|webp)\z~i', $media->path) && SiteImage::canOptimize($media->path)) {
            Storage::disk('public')->delete(SiteImage::variant($media->path));
        }
        $media->delete();
        return back()->with('success', 'Dosya silindi.');
    }

    public function reviews()
    {
        $reviews = Review::orderBy('sort_order')->latest()->get();
        return view('admin.cms.reviews', compact('reviews'));
    }

    public function storeReview(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'service' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'content' => ['required', 'string', 'max:1000'],
        ]);
        $data['is_approved'] = $request->boolean('is_approved');
        $data['is_featured'] = $request->boolean('is_featured');
        Review::create($data);
        return back()->with('success', 'Müşteri yorumu eklendi.');
    }

    public function updateReview(Request $request, Review $review)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'service' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'content' => ['required', 'string', 'max:1000'],
        ]);
        $data['is_approved'] = $request->boolean('is_approved');
        $data['is_featured'] = $request->boolean('is_featured');
        $review->update($data);
        return back()->with('success', 'Yorum güncellendi.');
    }

    public function deleteReview(Review $review)
    {
        $review->delete();
        return back()->with('success', 'Yorum silindi.');
    }

    public function faqs()
    {
        $faqs = Faq::orderBy('sort_order')->get();
        return view('admin.cms.faqs', compact('faqs'));
    }

    public function storeFaq(Request $request)
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'category' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        Faq::create($data);
        return back()->with('success', 'Soru eklendi.');
    }

    public function updateFaq(Request $request, Faq $faq)
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string'],
            'category' => ['nullable', 'string', 'max:100'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $faq->update($data);
        return back()->with('success', 'Soru güncellendi.');
    }

    public function deleteFaq(Faq $faq)
    {
        $faq->delete();
        return back()->with('success', 'Soru silindi.');
    }

    public function certificates()
    {
        $certificates = Certificate::orderBy('sort_order')->get();
        return view('admin.cms.certificates', compact('certificates'));
    }

    public function storeCertificate(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'issued_by' => ['nullable', 'string', 'max:255'],
            'issued_at' => ['nullable', 'date'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);
        if ($request->hasFile('image_file')) {
            $data['image'] = '/storage/' . SiteImage::store($request->file('image_file'), 'cms/certificates');
        }
        unset($data['image_file']);
        $data['is_active'] = $request->boolean('is_active', true);
        Certificate::create($data);
        return back()->with('success', 'Sertifika eklendi.');
    }

    public function updateCertificate(Request $request, Certificate $certificate)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'issued_by' => ['nullable', 'string', 'max:255'],
            'issued_at' => ['nullable', 'date'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);
        if ($request->hasFile('image_file')) {
            $data['image'] = '/storage/' . SiteImage::store($request->file('image_file'), 'cms/certificates');
        }
        unset($data['image_file']);
        $data['is_active'] = $request->boolean('is_active');
        $certificate->update($data);
        return back()->with('success', 'Sertifika güncellendi.');
    }

    public function deleteCertificate(Certificate $certificate)
    {
        $certificate->delete();
        return back()->with('success', 'Sertifika silindi.');
    }
}
