<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->with('category');

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('product_code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('stone_type', 'like', "%{$search}%")
                  ->orWhere('color', 'like', "%{$search}%");
            });
        }

        if ($categorySlug = $request->input('kategori')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($stoneType = $request->input('tas_turu')) {
            $query->where('stone_type', $stoneType);
        }

        if ($color = $request->input('renk')) {
            $query->where('color', 'like', "%{$color}%");
        }

        $products = $query->orderByDesc('is_featured')->latest()->paginate(12)->withQueryString();
        $categories = ProductCategory::active()->orderBy('sort_order')->get();
        $stoneTypes = Product::active()->whereNotNull('stone_type')->distinct()->pluck('stone_type');
        $colors = Product::active()->whereNotNull('color')->distinct()->pluck('color');

        return view('pages.catalog.index', compact('products', 'categories', 'stoneTypes', 'colors'));
    }

    public function show(string $slug)
    {
        $product = Product::active()->with(['category', 'services'])->where('slug', $slug)->firstOrFail();
        $product->incrementViews();

        $relatedProducts = Product::active()
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->limit(4)
            ->get();

        return view('pages.catalog.show', compact('product', 'relatedProducts'));
    }
}
