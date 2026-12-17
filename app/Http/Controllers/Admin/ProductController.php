<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Service;
use App\Support\SiteImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');
        if ($q = $request->input('q')) {
            $query->where(fn ($sub) => $sub->where('name', 'like', "%{$q}%")->orWhere('product_code', 'like', "%{$q}%"));
        }
        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = ProductCategory::orderBy('sort_order')->get();
        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = ProductCategory::orderBy('sort_order')->get();
        $services = Service::orderBy('sort_order')->get();
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true, 'stock_status' => 'in_stock', 'price_unit' => 'm²']),
            'categories' => $categories,
            'services' => $services,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateProduct($request);
        $product = Product::create($data);
        $product->services()->sync($request->input('service_ids', []));
        ActivityLog::record('product_created', $product);
        return redirect()->route('admin.products.index')->with('success', 'Ürün kataloğa eklendi.');
    }

    public function edit(Product $product)
    {
        $categories = ProductCategory::orderBy('sort_order')->get();
        $services = Service::orderBy('sort_order')->get();
        return view('admin.products.form', compact('product', 'categories', 'services'));
    }

    public function update(Request $request, Product $product)
    {
        $oldReference = $product->ai_reference_image;
        $data = $this->validateProduct($request, $product);
        $product->update($data);
        if ($oldReference && $oldReference !== $product->ai_reference_image && str_starts_with($oldReference, 'ai-stone-references/')) {
            Storage::disk('local')->delete($oldReference);
        }
        $product->services()->sync($request->input('service_ids', []));
        ActivityLog::record('product_updated', $product);
        return redirect()->route('admin.products.index')->with('success', 'Ürün güncellendi.');
    }

    public function destroy(Product $product)
    {
        $reference = $product->ai_reference_image;
        ActivityLog::record('product_deleted', $product);
        $product->delete();
        if ($reference && str_starts_with($reference, 'ai-stone-references/')) {
            Storage::disk('local')->delete($reference);
        }
        return redirect()->route('admin.products.index')->with('success', 'Ürün silindi.');
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
        ]);
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = true;
        ProductCategory::create($data);
        return back()->with('success', 'Ürün kategorisi eklendi.');
    }

    public function destroyCategory(ProductCategory $category)
    {
        $category->delete();
        return back()->with('success', 'Kategori silindi.');
    }

    private function validateProduct(Request $request, ?Product $existing = null): array
    {
        $ignoreId = $existing?->id;
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:products,slug,' . $ignoreId],
            'product_code' => ['nullable', 'string', 'max:60', 'unique:products,product_code,' . $ignoreId],
            'category_id' => ['nullable', 'exists:product_categories,id'],
            'stone_type' => ['nullable', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:100'],
            'surface' => ['nullable', 'string', 'max:100'],
            'thickness' => ['nullable', 'string', 'max:100'],
            'dimensions' => ['nullable', 'string', 'max:150'],
            'origin' => ['nullable', 'string', 'max:120'],
            'usage_areas_text' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'price_unit' => ['nullable', 'string', 'max:30'],
            'stock_status' => ['required', 'in:in_stock,low_stock,out_of_stock'],
            'stock_quantity' => ['nullable', 'integer', 'min:0'],
            'image_urls' => ['nullable', 'string'],
            'image_files.*' => ['nullable', 'image', 'max:4096'],
            'ai_reference_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096', 'dimensions:max_width=2500,max_height=2500'],
            'remove_ai_reference' => ['nullable', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ]);

        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_price_visible'] = $request->boolean('is_price_visible');

        if (!empty($data['usage_areas_text'])) {
            $data['usage_areas'] = array_values(array_filter(array_map('trim', explode(',', $data['usage_areas_text']))));
        }

        $images = $existing?->images ?? [];
        if ($request->has('image_urls')) {
            $images = SiteImage::galleryPaths($request->input('image_urls'), 'image_urls');
        }
        if ($request->hasFile('image_files')) {
            foreach ($request->file('image_files') as $file) {
                $images[] = '/storage/' . SiteImage::store($file, 'products', 'image_files');
            }
        }
        $data['images'] = $images;

        if ($request->hasFile('ai_reference_file')) {
            $reference = $request->file('ai_reference_file')->store('ai-stone-references', 'local');
            if (!$reference) {
                throw \Illuminate\Validation\ValidationException::withMessages(['ai_reference_file' => 'Taş dokusu kaydedilemedi.']);
            }
            $data['ai_reference_image'] = $reference;
        } elseif ($request->boolean('remove_ai_reference')) {
            $data['ai_reference_image'] = null;
        }

        unset($data['usage_areas_text'], $data['image_urls'], $data['image_files'], $data['ai_reference_file'], $data['remove_ai_reference']);
        return $data;
    }
}
