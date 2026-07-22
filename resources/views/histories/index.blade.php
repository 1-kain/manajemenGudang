@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4 max-w-md pb-20">

    <!-- Header & Tombol Kembali -->
    <div class="flex items-center gap-3 mb-4">
        <a href="{{ route('warehouse.show', $warehouse->id) }}" class="p-2 bg-gray-200 rounded-lg text-xs font-bold">&larr; Kembali</a>
        <div>
            <h1 class="text-lg font-bold">Riwayat Gudang</h1>
            <p class="text-xs text-gray-500">{{ $warehouse->name }}</p>
        </div>
    </div>

    <!-- Form Search History (Tanpa Pagination) -->
    <form method="GET" action="{{ route('history.index', $warehouse->id) }}" class="mb-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama barang / aktivitas..." class="w-full border rounded-lg px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
    </form>

    <!-- Daftar Log Riwayat -->
    <div class="space-y-2">
        @forelse($histories as $log)
            <div class="bg-white border rounded-xl p-3 text-xs shadow-sm flex justify-between items-start">
                <div class="space-y-1">
                    <span class="font-bold text-gray-800 text-sm block">{{ $log->product_name }}</span>
                    <p class="text-gray-500">{{ $log->description }}</p>
                    <span class="text-[10px] text-gray-400 block">{{ $log->created_at->format('d M Y, H:i') }}</span>
                </div>
                
                <!-- Badge Tipe Log -->
                <div class="text-right">
                    @if($log->type === 'tambah' || $log->type === 'transfer_masuk')
                        <span class="bg-green-100 text-green-700 font-bold px-2 py-1 rounded text-[11px] block">+{{ $log->amount }}</span>
                    @else
                        <span class="bg-red-100 text-red-700 font-bold px-2 py-1 rounded text-[11px] block">-{{ $log->amount }}</span>
                    @endif
                    <span class="text-[10px] uppercase font-semibold text-gray-400 mt-1 block">
                        {{ str_replace('_', ' ', $log->type) }}
                    </span>
                </div>
            </div>
        @empty
            <div class="text-center py-8 text-gray-400 text-xs">Belum ada riwayat aktivitas.</div>
        @endforelse
    </div>

</div>
@endsection