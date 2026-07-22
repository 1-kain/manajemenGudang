@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-6">
    
    <!-- Navigation & Header -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <a href="{{ route('warehouse.show', $warehouse->id) }}" class="text-xs font-semibold text-blue-600 hover:underline inline-flex items-center gap-1 mb-2">
                &larr; Kembali ke Detail Gudang
            </a>
            <h1 class="text-xl font-bold text-gray-900">Produk Stok Habis</h1>
            <p class="text-xs text-gray-500 mt-0.5">Gudang: <span class="font-semibold text-gray-700">{{ $warehouse->name }}</span></p>
        </div>
    </div>

    <!-- Tabel / Daftar Produk Habis -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        @if($products->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">
                            <th class="py-3 px-4">Kode</th>
                            <th class="py-3 px-4">Nama Produk</th>
                            <th class="py-3 px-4">Kategori/Ukuran</th>
                            <th class="py-3 px-4">Harga Jual</th>
                            <th class="py-3 px-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-xs">
                        @foreach($products as $product)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-3 px-4 font-mono text-gray-600">{{ $product->code ?? '-' }}</td>
                                <td class="py-3 px-4 font-semibold text-gray-800">{{ $product->name }}</td>
                                <td class="py-3 px-4 text-gray-500">
                                    {{ implode(' / ', array_filter([$product->size, $product->type, $product->color])) ?: '-' }}
                                </td>
                                <td class="py-3 px-4 font-medium text-gray-700">
                                    Rp {{ number_format($product->price ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 text-center">
                                    <span class="inline-block bg-red-50 text-red-600 font-semibold px-2.5 py-1 rounded-full text-[10px]">
                                        Stok 0
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <!-- Empty State jika tidak ada barang yang habis -->
            <div class="p-8 text-center">
                <div class="w-12 h-12 bg-green-50 text-green-600 rounded-full flex items-center justify-center mx-auto mb-3 font-bold text-lg">
                    ✓
                </div>
                <h3 class="text-sm font-bold text-gray-800">Semua Stok Aman</h3>
                <p class="text-xs text-gray-500 mt-1">Tidak ada produk yang habis di gudang ini saat ini.</p>
            </div>
        @endif
    </div>

</div>
@endsection