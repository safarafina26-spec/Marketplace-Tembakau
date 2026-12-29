<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MarketplaceController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::with(['category', 'user.profile', 'primaryImage'])
            ->where('status', 'active');

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('tobacco_type', 'like', "%{$search}%")
                    ->orWhere('variety', 'like', "%{$search}%")
                    ->orWhereHas('category', fn ($cat) => $cat->where('name', 'like', "%{$search}%"));
            });
        }

        if ($categoryId = $request->query('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($tobaccoType = $request->query('tobacco_type')) {
            $query->where('tobacco_type', 'like', "%{$tobaccoType}%");
        }

        if ($grade = $request->query('grade')) {
            $query->where('grade', $grade);
        }

        if ($kecamatan = $request->query('kecamatan')) {
            $query->where('origin_kecamatan', $kecamatan);
        }

        if ($minPrice = $request->query('min_price')) {
            $query->where('initial_price', '>=', (float) $minPrice);
        }

        if ($maxPrice = $request->query('max_price')) {
            $query->where('initial_price', '<=', (float) $maxPrice);
        }

        if ($minWeight = $request->query('min_weight')) {
            $query->where('stock', '>=', (float) $minWeight);
        }

        if ($request->boolean('in_stock')) {
            $query->where('stock', '>', 0);
        }

        $sort = $request->query('sort', 'latest');
        match ($sort) {
            'popular' => $query->orderByDesc('views_count')->latest(),
            'price_asc' => $query->orderBy('initial_price'),
            'price_desc' => $query->orderByDesc('initial_price'),
            default => $query->latest('published_at')->latest(),
        };

        $popularProducts = Product::with(['category', 'user.profile', 'primaryImage'])
            ->where('status', 'active')
            ->where('stock', '>', 0)
            ->orderByDesc('views_count')
            ->limit(4)
            ->get();

        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $kecamatans = Product::where('status', 'active')->distinct()->pluck('origin_kecamatan')->sort()->values();
        $grades = ['Super', 'Grade A', 'Grade B', 'Grade C', 'Campuran'];

        return view('marketplace.index', [
            'products' => $query->paginate(12)->withQueryString(),
            'popularProducts' => $popularProducts,
            'categories' => $categories,
            'kecamatans' => $kecamatans,
            'grades' => $grades,
        ]);
    }

    public function show(Product $product): View
    {
        if ($product->status !== 'active' && auth()->id() !== $product->user_id && ! auth()->user()?->isAdmin()) {
            abort(404);
        }

        $product->increment('views_count');
        $product->load(['category', 'user.profile', 'images']);

        $relatedProducts = Product::with(['primaryImage', 'user.profile'])
            ->where('status', 'active')
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->limit(4)
            ->get();

        return view('marketplace.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
