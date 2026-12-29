<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_users' => User::count(),
            'total_petani' => User::where('role', 'petani')->count(),
            'total_pengepul' => User::where('role', 'pengepul')->count(),
            'total_pedagang' => User::where('role', 'pedagang')->count(),
            'total_gudang' => User::where('role', 'gudang')->count(),
            'total_products' => Product::count(),
            'total_offers' => Offer::count(),
            'total_orders' => Order::count(),
            'completed_transactions' => Transaction::where('payment_status', 'lunas')->count(),
        ];

        $productsByCategory = Category::withCount('products')->get();

        $chartRoles = [
            'labels' => ['Petani', 'Pengepul', 'Pedagang', 'Gudang'],
            'data' => [
                $stats['total_petani'],
                $stats['total_pengepul'],
                $stats['total_pedagang'],
                $stats['total_gudang'],
            ],
        ];

        $chartCategories = [
            'labels' => $productsByCategory->pluck('name')->values(),
            'data' => $productsByCategory->pluck('products_count')->values(),
        ];

        $chartActivity = [
            'labels' => ['Produk', 'Penawaran', 'Pesanan', 'Transaksi Lunas'],
            'data' => [
                $stats['total_products'],
                $stats['total_offers'],
                $stats['total_orders'],
                $stats['completed_transactions'],
            ],
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'chartRoles' => $chartRoles,
            'chartCategories' => $chartCategories,
            'chartActivity' => $chartActivity,
            'latestUsers' => User::with('profile')->latest()->limit(5)->get(),
            'latestProducts' => Product::with(['user', 'category'])->latest()->limit(5)->get(),
            'latestOffers' => Offer::with(['product', 'buyer', 'seller'])->latest()->limit(5)->get(),
            'latestTransactions' => Transaction::with(['order.product', 'buyer', 'seller'])->latest()->limit(5)->get(),
        ]);
    }

    public function users(Request $request): View
    {
        $query = User::with('profile')->latest();

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($role = $request->query('role')) {
            $query->where('role', $role);
        }

        if ($status = $request->query('verification_status')) {
            $query->where('verification_status', $status);
        }

        return view('admin.users', [
            'users' => $query->paginate(15)->withQueryString(),
        ]);
    }

    public function verifyUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'verification_status' => ['required', 'in:pending,verified,rejected'],
            'can_sell' => ['nullable', 'boolean'],
        ]);

        $user->update([
            'verification_status' => $validated['verification_status'],
            'can_sell' => $request->has('can_sell') ? (bool) $validated['can_sell'] : $user->can_sell,
        ]);

        if ($user->profile && $validated['verification_status'] === 'verified') {
            $user->profile->update([
                'verified_by' => $request->user()->id,
                'verified_at' => now(),
            ]);
        }

        return back()->with('success', "Status akun {$user->name} berhasil diperbarui.");
    }

    public function categories(): View
    {
        return view('admin.categories', [
            'categories' => Category::withCount('products')->latest()->get(),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(4)),
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        return back()->with('success', 'Kategori produk berhasil ditambahkan.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->withErrors(['category' => 'Kategori yang masih memiliki produk tidak dapat dihapus.']);
        }

        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function exportTransactionsCsv(): StreamedResponse
    {
        $filename = 'laporan-transaksi-tembakau-madura-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Kode Transaksi',
                'Kode Pesanan',
                'Produk',
                'Penjual',
                'Pembeli',
                'Harga Disepakati (Rp/kg)',
                'Jumlah',
                'Total Transaksi (Rp)',
                'Metode Pembayaran',
                'Status Pembayaran',
                'Tanggal',
            ]);

            Transaction::with(['order.product', 'seller', 'buyer'])
                ->orderByDesc('id')
                ->chunk(100, function ($rows) use ($handle) {
                    foreach ($rows as $trx) {
                        fputcsv($handle, [
                            $trx->transaction_code,
                            $trx->order?->order_code,
                            $trx->order?->product?->name,
                            $trx->seller?->name,
                            $trx->buyer?->name,
                            $trx->agreed_price,
                            $trx->quantity,
                            $trx->total_amount,
                            $trx->payment_method,
                            $trx->payment_status,
                            $trx->created_at?->format('Y-m-d H:i:s'),
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
