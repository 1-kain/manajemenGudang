@extends('layouts.app')

@section('content')
<div x-data="{ 
    openCreateModal: {{ $errors->any() ? 'true' : 'false' }}, 
    openEditModal: false, 
    editData: { id: '', name: '', address: '' } 
    }" class="max-w-4xl mx-auto px-4 py-6">    
    <!-- Header Page -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Daftar Gudang</h1>
            <p class="text-xs text-gray-500 mt-1">Kelola lokasi penyimpanan barang Anda</p>
        </div>
        <button @click="openCreateModal = true" 
            class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-sm transition flex items-center gap-1.5">
            <span>+ Tambah Gudang</span>
        </button>
    </div>

    <!-- Grid List Gudang -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        @forelse($warehouses as $warehouse)
            <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-2">
                        <h2 class="font-bold text-gray-800 text-base">{{ $warehouse->name }}</h2>
                        <span class="text-[10px] bg-blue-50 text-blue-600 font-semibold px-2 py-0.5 rounded-full">
                            {{ $warehouse->products_count ?? 0 }} Produk
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mb-4 line-clamp-2">
                        {{ $warehouse->address ?? 'Tidak ada alamat tercantum' }}
                    </p>
                </div>

                <div class="flex items-center justify-between border-t border-gray-100 pt-3 mt-2">
                    <a href="{{ route('warehouse.show', $warehouse->id) }}" 
                        class="text-xs font-semibold text-blue-600 hover:underline">
                        Lihat Stok &rarr;
                    </a>
                    
                    <div class="flex items-center gap-2">
                        <!-- Tombol Edit -->
                        <button @click="editData = { id: '{{ $warehouse->id }}', name: '{{ addslashes($warehouse->name) }}', address: '{{ addslashes($warehouse->address) }}' }; openEditModal = true"
                            class="text-xs text-gray-500 hover:text-yellow-600 font-medium">
                            Edit
                        </button>

                        <!-- Tombol Hapus -->
                        <form action="{{ route('warehouse.destroy', $warehouse->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus gudang ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white p-8 rounded-2xl border border-gray-100 text-center">
                <p class="text-xs text-gray-500 mb-3">Belum ada gudang yang terdaftar.</p>
                <button @click="openCreateModal = true" class="text-xs text-blue-600 font-semibold hover:underline">
                    + Buat gudang pertama Anda
                </button>
            </div>
        @endforelse
    </div>

    <!-- Modal Tambah Gudang -->
    <div x-show="openCreateModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Backdrop / Tirai Hitam (Hanya menutup latar belakang) -->
            <div x-show="openCreateModal" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="openCreateModal = false" 
                 class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-40"></div>

            <!-- Trick untuk meratakan modal di tengah layar -->
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Kotak Panel Modal (Diberi relative z-10 agar berada DI ATAS backdrop) -->
            <div x-show="openCreateModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative z-10 inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-2xl shadow-xl">
                
                <h3 class="text-lg font-bold text-gray-900 mb-4">Tambah Gudang Baru</h3>
                
                <form action="{{ route('warehouse.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <!-- Input Nama Gudang -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Gudang *</label>
                        <input type="text" 
                            name="name" 
                            value="{{ old('name') }}" 
                            class="w-full px-3.5 py-2 border @error('name') border-red-500 @else border-gray-300 @enderror rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        
                        <!-- Pesan Error Nama -->
                        @error('name')
                            <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Input Alamat Gudang -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat Gudang *</label>
                        <textarea name="address" 
                                rows="3" 
                                class="w-full px-3.5 py-2 border @error('address') border-red-500 @else border-gray-300 @enderror rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('address') }}</textarea>
                        
                        <!-- Pesan Error Alamat -->
                        @error('address')
                            <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="openCreateModal = false" class="px-4 py-2 text-xs font-medium text-gray-600 hover:bg-gray-100 rounded-xl">Batal</button>
                        <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Gudang -->
    <div x-show="openEditModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Backdrop -->
            <div x-show="openEditModal" 
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="openEditModal = false" 
                 class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-40"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Kotak Panel Modal (Diberi relative z-10) -->
            <div x-show="openEditModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative z-10 inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-2xl shadow-xl">
                
                <h3 class="text-lg font-bold text-gray-900 mb-4">Edit Gudang</h3>
                
                <form :action="'/warehouses/' + editData.id" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Gudang</label>
                        <input type="text" name="name" x-model="editData.name" required class="w-full px-3.5 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Alamat Gudang</label>
                        <textarea name="address" x-model="editData.address" rows="3" class="w-full px-3.5 py-2 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="openEditModal = false" class="px-4 py-2 text-xs font-medium text-gray-600 hover:bg-gray-100 rounded-xl">Batal</button>
                        <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection