<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\StockStatus;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_products' => Product::query()->count(),
            'in_stock_products' => Product::query()->where('stock_status', StockStatus::InStock->value)->count(),
            'featured_products' => Product::query()->where('is_featured', true)->count(),
            'total_categories' => Category::query()->count(),
        ];

        $recentProducts = Product::query()
            ->with(['category', 'primaryImage'])
            ->latest('id')
            ->limit(8)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentProducts' => $recentProducts,
        ]);
    }
}
