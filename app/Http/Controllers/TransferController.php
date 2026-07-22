<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\History;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        $sourceProduct = Product::findOrFail($request->source_product_id);
        $targetWarehouse = Warehouse::findOrFail($request->target_warehouse_id);
        $qty = (int) $request->qty;

        // Cek kecukupan stok gudang asal
        if ($sourceProduct->stock < $qty) {
            return back()->with('error', 'Stok produk asal tidak mencukupi untuk ditransfer!');
        }

        // Jalankan Database Transaction untuk menjamin integritas data (ACID Compliance)
        DB::transaction(function () use ($sourceProduct, $targetWarehouse, $qty, $request, $warehouse) {
            
            // 1. Kurangi stok di gudang asal
            $sourceProduct->decrement('stock', $qty);

            // 2. Catat Log History di Gudang Asal
            History::create([
                'warehouse_id' => $warehouse->id,
                'product_id'   => $sourceProduct->id,
                'product_name' => $sourceProduct->name,
                'type'         => 'transfer_keluar',
                'amount'       => $qty,
                'description'  => "Transfer {$qty} unit ke Gudang: {$targetWarehouse->name}",
            ]);

            // 3. Tangani Gudang Tujuan (Merge atau Buat Baru)
            if ($request->mode === 'merge') {
                $targetProduct = Product::findOrFail($request->target_product_id);
                $targetProduct->increment('stock', $qty);
            } else {
                // Buat produk baru di gudang tujuan (Salin master data)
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

            // 4. Catat Log History di Gudang Tujuan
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
    }

    private function authorizeWarehouse(Warehouse $warehouse)
    {
        if ($warehouse->user_id !== auth()->id()) {
            abort(403, 'Akses ditolak.');
        }
    }
}
