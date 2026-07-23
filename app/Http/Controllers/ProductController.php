<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\History;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// Import Driver dan ImageManager untuk Intervention Image v3
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ProductController extends Controller
{
    // Halaman Dalam Gudang (Daftar Produk, Filter, Sorting, Search, Pagination)
    public function index(Warehouse $warehouse, Request $request)
    {
        $this->authorizeWarehouse($warehouse);

        // 1. Logika Sorting Persisten via Session
        if ($request->has('sort')) {
            session(['product_sort_' . $warehouse->id => $request->sort]);
        }
        $sortBy = session('product_sort_' . $warehouse->id, 'a-z'); // Default: a-z

        // 2. Query Utama Produk
        $query = $warehouse->products();

        // Fitur Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Fitur Sorting
        match ($sortBy) {
            'z-a'        => $query->orderBy('name', 'desc'),
            'stock-high' => $query->orderBy('stock', 'desc'),
            'stock-low'  => $query->orderBy('stock', 'asc'),
            'price-high' => $query->orderBy('price', 'desc'),
            'price-low'  => $query->orderBy('price', 'asc'),
            default      => $query->orderBy('name', 'asc'), // 'a-z'
        };

        $products = $query->paginate(10)->withQueryString();

        // Hitung badge notifikasi stok kosong
        $emptyStockCount = $warehouse->products()->where('stock', 0)->count();

        return view('products.index', compact('warehouse', 'products', 'sortBy', 'emptyStockCount'));
    }

    // Tambah Produk Baru
    public function store(Request $request, Warehouse $warehouse)
    {
        $this->authorizeWarehouse($warehouse);

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'code'  => 'required|string|max:100',
            'size'  => 'nullable|string|max:50',
            'type'  => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', // Maksimal 5MB input
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $this->processAndSaveImage($request->file('photo'));
        }

        $warehouse->products()->create($validated);

        return back()->with('success', 'Produk berhasil ditambahkan!');
    }

    // Edit Semua Data Produk
    public function update(Request $request, Product $product)
    {
        $this->authorizeWarehouse($product->warehouse);

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'code'  => 'required|string|max:100',
            'size'  => 'nullable|string|max:50',
            'type'  => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('photo')) {
            // Hapus foto lama jika ada
            if ($product->photo && Storage::disk('public')->exists($product->photo)) {
                Storage::disk('public')->delete($product->photo);
            }
            // Simpan foto baru dengan kompresi WebP
            $validated['photo'] = $this->processAndSaveImage($request->file('photo'));
        }

        $product->update($validated);

        return back()->with('success', 'Data produk berhasil diperbarui!');
    }

    // Quick Update Stok (+ / - Stok via Modal Popup)
    public function adjustStock(Request $request, Product $product)
    {
        $this->authorizeWarehouse($product->warehouse);

        $request->validate([
            'action' => 'required|in:tambah,kurang',
            'amount' => 'required|integer|min:1',
        ]);

        $amount = (int) $request->amount;
        $type = $request->action;

        if ($type === 'kurang' && $product->stock < $amount) {
            return back()->with('error', 'Stok tidak mencukupi untuk dikurangi!');
        }

        // Update Stok Produk
        if ($type === 'tambah') {
            $product->increment('stock', $amount);
        } else {
            $product->decrement('stock', $amount);
        }

        // Catat ke History
        History::create([
            'warehouse_id' => $product->warehouse_id,
            'product_id'   => $product->id,
            'product_name' => $product->name,
            'type'         => $type,
            'amount'       => $amount,
            'description'  => "Penyesuaian stok manual ({$type} {$amount})",
        ]);

        return back()->with('success', 'Stok berhasil diperbarui!');
    }

    // Halaman Khusus Stok Kosong
    public function emptyStock(Warehouse $warehouse)
    {
        $this->authorizeWarehouse($warehouse);

        $products = $warehouse->products()->where('stock', 0)->latest()->get();

        return view('products.empty-stock', compact('warehouse', 'products'));
    }

    // Helper method untuk kompresi dan konversi gambar ke WebP (Intervention v3)
    private function processAndSaveImage($file)
    {
        // Pastikan folder tujuan ada
        if (!file_exists(storage_path('app/public/products'))) {
            mkdir(storage_path('app/public/products'), 0775, true);
        }

        // Inisialisasi Intervention Image Manager dengan driver GD
        $manager = new ImageManager(new Driver());

        // Baca file gambar
        $image = $manager->read($file->getRealPath());

        // Resize gambar agar lebar maksimal 800px (rasio tinggi otomatis)
        $image->scaleDown(width: 800);

        // Generate nama file unik dengan ekstensi .webp
        $filename = 'products/' . time() . '_' . uniqid() . '.webp';

        // Konversi ke format WebP dengan kualitas 80 dan simpan
        $encodedImage = $image->toWebp(80);
        Storage::disk('public')->put($filename, (string) $encodedImage);

        return $filename;
    }

    // Helper otorisasi kepemilikan gudang
    private function authorizeWarehouse(Warehouse $warehouse)
    {
        if ($warehouse->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }
    }
}