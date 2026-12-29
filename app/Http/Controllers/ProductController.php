<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    use AuthorizesRequests;

    private const KECAMATANS = [
        'Pamekasan', 'Pademawu', 'Galis', 'Larangan', 'Tlanakan',
        'Proppo', 'Palengaan', 'Pegantenan', 'Kadur', 'Pakong',
        'Waru', 'Batumarmar', 'Pasean',
    ];

    private const GRADES = ['Super', 'Grade A', 'Grade B', 'Grade C', 'Campuran'];

    public function index(Request $request): View
    {
        $this->authorize('create', Product::class);

        $query = Product::with(['category', 'primaryImage'])->latest();
        if (! $request->user()->isAdmin()) {
            $query->where('user_id', $request->user()->id);
        }

        return view('products.index', [
            'products' => $query->paginate(12),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Product::class);

        return view('products.create', [
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'kecamatans' => self::KECAMATANS,
            'grades' => self::GRADES,
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $this->authorize('create', Product::class);

        DB::transaction(function () use ($request) {
            $data = $request->validated();
            $slug = Str::slug($data['name']) . '-' . Str::lower(Str::random(6));

            $product = Product::create([
                'user_id' => $request->user()->id,
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'slug' => $slug,
                'tobacco_type' => $data['tobacco_type'],
                'variety' => $data['variety'] ?? null,
                'grade' => $data['grade'],
                'weight' => $data['weight'],
                'weight_unit' => $data['weight_unit'],
                'initial_price' => $data['initial_price'],
                'stock' => $data['stock'],
                'origin_kecamatan' => $data['origin_kecamatan'],
                'origin_location' => $data['origin_location'],
                'description' => $data['description'],
                'status' => $data['status'],
                'published_at' => $data['status'] === 'active' ? now() : null,
            ]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $file) {
                    $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('products', $filename, 'public');
                    $product->images()->create([
                        'image_path' => $path,
                        'is_primary' => $index === 0,
                        'sort_order' => $index,
                    ]);
                }
            }
        });

        return redirect()->route('products.index')->with('success', 'Produk tembakau berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $this->authorize('update', $product);

        return view('products.edit', [
            'product' => $product->load('images'),
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'kecamatans' => self::KECAMATANS,
            'grades' => self::GRADES,
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);

        DB::transaction(function () use ($request, $product) {
            $data = $request->validated();

            $product->update([
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'tobacco_type' => $data['tobacco_type'],
                'variety' => $data['variety'] ?? null,
                'grade' => $data['grade'],
                'weight' => $data['weight'],
                'weight_unit' => $data['weight_unit'],
                'initial_price' => $data['initial_price'],
                'stock' => $data['stock'],
                'origin_kecamatan' => $data['origin_kecamatan'],
                'origin_location' => $data['origin_location'],
                'description' => $data['description'],
                'status' => $data['status'],
                'published_at' => $product->published_at ?? ($data['status'] === 'active' ? now() : null),
            ]);

            if ($request->hasFile('images')) {
                $hasPrimary = $product->images()->where('is_primary', true)->exists();
                $nextOrder = (int) $product->images()->max('sort_order') + 1;

                foreach ($request->file('images') as $index => $file) {
                    $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('products', $filename, 'public');
                    $product->images()->create([
                        'image_path' => $path,
                        'is_primary' => ! $hasPrimary && $index === 0,
                        'sort_order' => $nextOrder + $index,
                    ]);
                }
            }
        });

        return redirect()->route('products.index')->with('success', 'Produk tembakau berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);

        foreach ($product->images as $image) {
            if (Storage::disk('public')->exists($image->image_path)) {
                Storage::disk('public')->delete($image->image_path);
            }
        }
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk tembakau berhasil dihapus.');
    }
}
