<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\History;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception; // Tambahkan ini untuk menangani error dalam transaksi

class TransferController extends Controller
{
    // API Endpoint: Mengambil daftar produk di gudang tujuan untuk Smart Search Combobox
    public function getTargetProducts(Warehouse $warehouse, Request $request)
    {
        $this->authorizeWarehouse($warehouse);

        $search = $request->query('q');

        $products = $warehouse->products()
            ->when($search, function ($query, $s) {
                $query->where('name', 'like', "%{$s}%")
                      ->orWhere('code', 'like', "%{$s}%");
            })
            ->select('id', 'name', 'code', 'stock')
            ->limit(10)
            ->get();

        return response()->json($products);
    }

    // Eksekusi Transfer Produk
    public function process(Request $request, Warehouse $warehouse)
    {
        $this->authorizeWarehouse($warehouse);

        $request->validate([
            'source_product_id' => 'required|exists:products,id',
            'target_warehouse_id' => 'required|exists:warehouses,id|different:' . $warehouse->id,
            'qty' => 'required|integer|min:1',
            'mode' => 'required|in:merge,new',
            'target_product_id' => 'required_if:mode,merge|nullable|exists:products,id',
        ]);

        $targetWarehouse = Warehouse::findOrFail($request->target_warehouse_id);
        $qty = (int) $request->qty;

        try {
            // Jalankan Database Transaction
            DB::transaction(function () use ($request, $targetWarehouse, $qty, $warehouse) {
                
                // 1. Ambil produk asal dan KUNCI barisnya (lockForUpdate) untuk mencegah stok minus karena double-click
                $sourceProduct = Product::where('id', $request->source_product_id)
                                        ->lockForUpdate()
                                        ->firstOrFail();

                // Cek kecukupan stok di DALAM transaksi setelah dikunci
                if ($sourceProduct->stock < $qty) {
                    throw new Exception('Stok produk asal tidak mencukupi untuk ditransfer!');
                }

                // 2. Kurangi stok di gudang asal
                $sourceProduct->decrement('stock', $qty);

                // 3. Catat Log History di Gudang Asal
                History::create([
                    'warehouse_id' => $warehouse->id,
                    'product_id'   => $sourceProduct->id,
                    'product_name' => $sourceProduct->name,
                    'type'         => 'transfer_keluar',
                    'amount'       => $qty,
                    'description'  => "Transfer {$qty} unit ke Gudang: {$targetWarehouse->name}",
                ]);

                // 4. Tangani Gudang Tujuan (Merge atau Buat Baru)
                if ($request->mode === 'merge') {
                    // Kunci juga produk target saat ditambah stoknya
                    $targetProduct = Product::where('id', $request->target_product_id)
                                            ->lockForUpdate()
                                            ->firstOrFail();
                    $targetProduct->increment('stock', $qty);
                } else {
                    // Buat produk baru di gudang tujuan (Salin master data)
                    $targetProduct = clone $sourceProduct; // Cara efisien menyalin data
                    $targetProduct = Product::create([
                        'warehouse_id' => $targetWarehouse->id,
                        'name'         => $sourceProduct->name,
                        'code'         => $sourceProduct->code,
                        'size'         => $sourceProduct->size,
                        'type'         => $sourceProduct->type,
                        'color'        => $sourceProduct->color,
                        'price'        => $sourceProduct->price,
                        'photo'        => $sourceProduct->photo,
                        'stock'        => $qty,
                    ]);
                }

                // 5. Catat Log History di Gudang Tujuan
                History::create([
                    'warehouse_id' => $targetWarehouse->id,
                    'product_id'   => $targetProduct->id,
                    'product_name' => $targetProduct->name,
                    'type'         => 'transfer_masuk',
                    'amount'       => $qty,
                    'description'  => "Transfer masuk {$qty} unit dari Gudang: {$warehouse->name}",
                ]);
            });

            return back()->with('success', 'Transfer produk berhasil diproses!');

        } catch (Exception $e) {
            // Jika ada error (stok tidak cukup, database error, dll), transaksi digagalkan otomatis
            // dan pesan error dikembalikan ke user
            return back()->with('error', $e->getMessage());
        }
    }

    private function authorizeWarehouse(Warehouse $warehouse)
    {
        if ($warehouse->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }
    }
}