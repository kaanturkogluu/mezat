<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\StockStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount('products')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $totalProductsCount = Product::query()->count();

        $activeCategory = null;
        $categorySlug = trim((string) $request->query('kategori', ''));
        if ($categorySlug !== '') {
            $activeCategory = $categories->firstWhere('slug', $categorySlug);
        }

        $search = trim((string) $request->query('ara', ''));
        $material = trim((string) $request->query('malzeme', ''));
        $tag = trim((string) $request->query('ozellik', ''));
        $sort = trim((string) $request->query('sirala', 'onerilen'));

        $materials = Product::query()
            ->when($activeCategory, fn (Builder $query) => $query->where('category_id', $activeCategory->id))
            ->whereNotNull('material')
            ->where('material', '!=', '')
            ->distinct()
            ->orderBy('material')
            ->pluck('material');

        $query = Product::query()
            ->with(['category', 'primaryImage']);

        if ($activeCategory) {
            $query->where('category_id', $activeCategory->id);
        }

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search): void {
                $like = '%'.$search.'%';
                $builder->where('name', 'like', $like)
                    ->orWhere('code', 'like', $like)
                    ->orWhere('material', 'like', $like)
                    ->orWhere('description', 'like', $like);
            });
        }

        if ($material !== '') {
            $query->where('material', $material);
        }

        if ($tag === 'yeni') {
            $query->where('is_new', true);
        } elseif ($tag === 'one-cikan') {
            $query->where('is_featured', true);
        } elseif ($tag === 'stokta') {
            $query->where('stock_status', StockStatus::InStock->value);
        } elseif ($tag === 'fiyatli') {
            $query->where('show_price', true)->whereNotNull('price');
        }

        match ($sort) {
            'yeni' => $query->orderByDesc('is_new')->orderByDesc('created_at'),
            'kod' => $query->orderBy('code'),
            'fiyat-artan' => $query->orderByRaw('CASE WHEN show_price = 1 AND price IS NOT NULL THEN 0 ELSE 1 END')
                ->orderBy('price'),
            'fiyat-azalan' => $query->orderByRaw('CASE WHEN show_price = 1 AND price IS NOT NULL THEN 0 ELSE 1 END')
                ->orderByDesc('price'),
            default => $query->orderByDesc('is_featured')
                ->orderByDesc('is_new')
                ->orderBy('sort_order')
                ->orderByDesc('id'),
        };

        $products = $query->paginate(16)->withQueryString();

        return view('catalog.index', [
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'totalProductsCount' => $totalProductsCount,
            'materials' => $materials,
            'products' => $products,
            'filters' => [
                'kategori' => $categorySlug,
                'ara' => $search,
                'malzeme' => $material,
                'ozellik' => $tag,
                'sirala' => $sort,
            ],
            'settings' => Setting::allMap(),
        ]);
    }

    public function show(Product $product): View
    {
        $product->load(['category', 'images', 'attributesList']);

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $relatedProducts = Product::query()
            ->with(['category', 'primaryImage'])
            ->where('id', '!=', $product->id)
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$product->category_id])
            ->orderByDesc('is_featured')
            ->limit(4)
            ->get();

        return view('catalog.show', [
            'product' => $product,
            'categories' => $categories,
            'relatedProducts' => $relatedProducts,
            'settings' => Setting::allMap(),
        ]);
    }
}
