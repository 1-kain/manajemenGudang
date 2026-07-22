<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WarehouseController extends Controller
{
    // Halaman Utama: Menampilkan daftar gudang berbentuk Card
    public function index()
    {
        // PENTING: Tambahkan withCount('products') agar $warehouse->products_count di Blade terisi otomatis
        $warehouses = auth()->user()->warehouses()->withCount('products')->latest()->get();

        return view('warehouses.index', compact('warehouses'));
    }

    // Proses Tambah Gudang Baru
    public function store(Request $request)
    {
        // 1. Validasi tunggal yang ringkas dan jelas
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255', Rule::unique('warehouses')->where('user_id', auth()->id())],
            'address' => ['required', 'string', 'min:5'],
        ], [
            'name.required'    => 'Nama gudang tidak boleh kosong.',
            'name.unique'      => 'Nama gudang sudah ada, gunakan nama lain.',
            'address.required' => 'Alamat gudang tidak boleh kosong.',
            'address.min'      => 'Alamat gudang terlalu pendek (minimal 5 karakter).',
        ]);

        // 2. Eksekusi simpan CUKUP SATU KALI via relasi user yang sedang login
        auth()->user()->warehouses()->create($validated);

        return redirect()->route('warehouse.index')->with('success', 'Gudang berhasil dibuat!');
    }

    // Proses Edit Gudang
    public function update(Request $request, Warehouse $warehouse)
    {
        $this->authorizeWarehouse($warehouse);

        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:255', Rule::unique('warehouses')->ignore($warehouse->id)->where('user_id', auth()->id())],
            'address' => ['required', 'string', 'min:5'],
        ], [
            'name.required'    => 'Nama gudang tidak boleh kosong.',
            'name.unique'      => 'Nama gudang sudah ada, gunakan nama lain.',
            'address.required' => 'Alamat gudang tidak boleh kosong.',
            'address.min'      => 'Alamat gudang terlalu pendek (minimal 5 karakter).',
        ]);

        $warehouse->update($validated);

        return redirect()->route('warehouse.index')->with('success', 'Gudang berhasil diperbarui!');
    }

    // Proses Hapus Gudang
    public function destroy(Warehouse $warehouse)
    {
        $this->authorizeWarehouse($warehouse);

        if ($warehouse->products()->exists()) {
            return back()->with('error', 'Gudang tidak bisa dihapus karena masih terdapat produk di dalamnya!');
        }

        $warehouse->delete();

        return redirect()->route('warehouse.index')->with('success', 'Gudang berhasil dihapus!');
    }

    private function authorizeWarehouse(Warehouse $warehouse)
    {
        if ($warehouse->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke gudang ini.');
        }
    }
}