<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\StockStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()->orderBy('sort_order')->orderBy('name')->get();

        $search = trim((string) $request->query('ara', ''));
        $categoryId = $request->integer('kategori');
        $stock = trim((string) $request->query('stok', ''));

        $products = Product::query()
            ->with(['category', 'primaryImage'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $like = '%'.$search.'%';
                $query->where(function (Builder $nested) use ($like): void {
                    $nested->where('name', 'like', $like)
                        ->orWhere('code', 'like', $like)
                        ->orWhere('material', 'like', $like);
                });
            })
            ->when($categoryId > 0, fn (Builder $query) => $query->where('category_id', $categoryId))
            ->when($stock !== '', fn (Builder $query) => $query->where('stock_status', $stock))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => $categories,
            'stockStatuses' => StockStatus::cases(),
            'filters' => [
                'ara' => $search,
                'kategori' => $categoryId,
                'stok' => $stock,
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'categories' => Category::query()->orderBy('sort_order')->orderBy('name')->get(),
            'stockStatuses' => StockStatus::cases(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $code = strtoupper(trim((string) $validated['code']));

        $product = Product::query()->create([
            'category_id' => $validated['category_id'],
            'name' => trim((string) $validated['name']),
            'slug' => $this->generateUniqueSlug((string) $validated['name'], $code),
            'code' => $code,
            'material' => $validated['material'] ?? null,
            'dimensions' => $validated['dimensions'] ?? null,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'] !== null && $validated['price'] !== '' ? $validated['price'] : null,
            'show_price' => $request->boolean('show_price'),
            'stock_status' => $validated['stock_status'],
            'is_featured' => $request->boolean('is_featured'),
            'is_new' => $request->boolean('is_new'),
            'is_legal_collector_item' => $request->boolean('is_legal_collector_item'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        $this->syncAttributes($product, $request);
        $this->storeUploadedImages($product, $request->file('images', []));

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('status', "Ürün eklendi: {$product->code} — {$product->name}");
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'attributesList']);

        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::query()->orderBy('sort_order')->orderBy('name')->get(),
            'stockStatuses' => StockStatus::cases(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();
        $code = strtoupper(trim((string) $validated['code']));

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => trim((string) $validated['name']),
            'slug' => $this->generateUniqueSlug((string) $validated['name'], $code, $product->id),
            'code' => $code,
            'material' => $validated['material'] ?? null,
            'dimensions' => $validated['dimensions'] ?? null,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'] !== null && $validated['price'] !== '' ? $validated['price'] : null,
            'show_price' => $request->boolean('show_price'),
            'stock_status' => $validated['stock_status'],
            'is_featured' => $request->boolean('is_featured'),
            'is_new' => $request->boolean('is_new'),
            'is_legal_collector_item' => $request->boolean('is_legal_collector_item'),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        $this->syncAttributes($product, $request);
        $this->storeUploadedImages($product, $request->file('images', []));

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('status', "Ürün güncellendi: {$product->code}");
    }

    public function quickUpdate(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'field' => ['required', Rule::in(['show_price', 'is_featured', 'is_new', 'stock_status'])],
            'value' => ['nullable'],
        ]);

        if ($validated['field'] === 'stock_status') {
            $request->validate([
                'value' => ['required', Rule::enum(StockStatus::class)],
            ]);
            $product->update(['stock_status' => $validated['value']]);
        } else {
            $field = $validated['field'];
            $product->update([$field => ! (bool) $product->{$field}]);
        }

        return back()->with('status', "{$product->code} ürün durumu güncellendi.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->load('images');
        $code = $product->code;

        foreach ($product->images as $image) {
            if (Storage::disk('uploads')->exists($image->path)) {
                Storage::disk('uploads')->delete($image->path);
            }
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('status', "Ürün silindi: {$code}");
    }

    private function generateUniqueSlug(string $name, string $code, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        if ($base === '') {
            $base = Str::slug($code) ?: 'urun';
        }

        $slug = $base;
        $counter = 1;

        while (
            Product::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn (Builder $q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.Str::slug($code).($counter > 1 ? '-'.$counter : '');
            $counter++;
        }

        return $slug;
    }

    private function syncAttributes(Product $product, Request $request): void
    {
        $labels = $request->input('attr_labels', []);
        $values = $request->input('attr_values', []);

        $product->attributesList()->delete();

        if (! is_array($labels) || ! is_array($values)) {
            return;
        }

        $order = 0;
        foreach ($labels as $index => $rawLabel) {
            $label = trim((string) $rawLabel);
            $value = trim((string) ($values[$index] ?? ''));

            if ($label === '' || $value === '') {
                continue;
            }

            $product->attributesList()->create([
                'label' => $label,
                'value' => $value,
                'sort_order' => $order++,
            ]);
        }
    }

    /**
     * @param  array<int, UploadedFile>|UploadedFile|null  $files
     */
    private function storeUploadedImages(Product $product, array|UploadedFile|null $files): void
    {
        if ($files === null) {
            return;
        }

        $fileList = is_array($files) ? $files : [$files];
        $hasPrimary = $product->images()->where('is_primary', true)->exists();
        $nextOrder = (int) $product->images()->max('sort_order') + 1;

        foreach ($fileList as $file) {
            if (! $file instanceof UploadedFile || ! $file->isValid()) {
                continue;
            }

            $path = $file->store('products', 'uploads');

            $product->images()->create([
                'path' => $path,
                'alt' => $product->name,
                'is_primary' => ! $hasPrimary,
                'sort_order' => $nextOrder++,
            ]);

            $hasPrimary = true;
        }
    }
}
