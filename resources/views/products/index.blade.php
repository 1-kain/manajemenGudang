@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4 max-w-md pb-24" x-data="productApp()">
   
    <!-- Tombol Navigasi Kembali ke Daftar Utama Gudang -->
    <div class="mb-5">
        <a href="{{ route('warehouse.index') }}" 
        class="inline-flex items-center gap-2 px-3.5 py-2 text-xs font-semibold text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 hover:border-gray-300 rounded-xl transition shadow-sm">
            
            <span>&larr; Kembali ke Daftar Gudang</span>
        </a>
    </div>

    <!-- Header Gudang & Pencarian -->
    <div class="flex justify-between items-center mb-4">
        <div>
            <h1 class="text-xl font-bold">{{ $warehouse->name }}</h1>
            <p class="text-xs text-gray-500">{{ $warehouse->address }}</p>
        </div>
        
        <!-- Badge Stok Kosong -->
        <a href="{{ route('warehouse.empty-stock', $warehouse->id) }}" class="relative inline-block bg-gray-100 p-2 rounded-lg text-xs font-semibold text-gray-700">
            Stok Kosong
            @if($emptyStockCount > 0)
                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] w-5 h-5 rounded-full flex items-center justify-center font-bold">
                    {{ $emptyStockCount }}
                </span>
            @endif
        </a>
    </div>

    <!-- Filter Search, Sort & Tombol Tambah Produk -->
    <div class="mb-4 space-y-2">
        <form method="GET" action="{{ route('warehouse.show', $warehouse->id) }}" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/kode..." class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            
            <!-- Sorting Persisten -->
            <select name="sort" onchange="this.form.submit()" class="border rounded-lg px-2 py-2 text-sm bg-white">
                <option value="a-z" {{ $sortBy == 'a-z' ? 'selected' : '' }}>A - Z</option>
                <option value="z-a" {{ $sortBy == 'z-a' ? 'selected' : '' }}>Z - A</option>
                <option value="stock-high" {{ $sortBy == 'stock-high' ? 'selected' : '' }}>Stok Terbanyak</option>
                <option value="stock-low" {{ $sortBy == 'stock-low' ? 'selected' : '' }}>Stok Tersedikit</option>
                <option value="price-high" {{ $sortBy == 'price-high' ? 'selected' : '' }}>Harga Termahal</option>
                <option value="price-low" {{ $sortBy == 'price-low' ? 'selected' : '' }}>Harga Termurah</option>
            </select>
        </form>

        <!-- Tombol Tambah Produk Baru -->
        <button @click="openCreateModal()" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded-lg text-xs shadow-sm flex items-center justify-center gap-1">
            <span>+</span> Tambah Produk Baru
        </button>
    </div>

    <!-- Daftar Produk (Card List) -->
    <div class="space-y-3">
        @forelse($products as $product)
            <div class="border rounded-xl p-3 shadow-sm bg-white flex justify-between items-center cursor-pointer hover:border-blue-400 transition"
                 @click="openDetailModal({{ json_encode($product) }})">
                
                <!-- Info Utama Produk -->
                <div>
                    <h2 class="font-bold text-gray-800 text-base">{{ $product->name }}</h2>
                    <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded">Kode: {{ $product->code }}</span>
                    <p class="text-xs font-semibold text-blue-600 mt-1">Rp {{ number_format($product->price, 0, ',', '.') }} | Stok: {{ $product->stock }}</p>
                </div>

                <!-- Tombol Edit -->
                <button @click.stop="openEditModal({{ json_encode($product) }})" class="bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs px-3 py-2 rounded-lg font-medium">
                    Edit
                </button>
            </div>
        @empty
            <div class="text-center py-8 text-gray-400 text-sm">Belum ada produk di gudang ini.</div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $products->links() }}
    </div>

    <!-- ================= MODAL TAMBAH PRODUK BARU ================= -->
    <div x-show="isCreateOpen" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-2xl p-5 relative max-h-[90vh] overflow-y-auto">
            <button @click="closeAllModals()" class="absolute top-4 right-4 text-gray-400 font-bold">&times;</button>
            <h3 class="text-base font-bold mb-3">Tambah Produk Baru</h3>

            <form action="{{ route('product.store', $warehouse->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block font-medium mb-1">Nama Produk *</label>
                    <input type="text" name="name" required class="w-full border rounded p-2">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-medium mb-1">Kode Produk *</label>
                        <input type="text" name="code" required class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Stok Awal *</label>
                        <input type="number" name="stock" value="0" min="0" required class="w-full border rounded p-2">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="block font-medium mb-1">Ukuran</label>
                        <input type="text" name="size" class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Jenis</label>
                        <input type="text" name="type" class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Warna</label>
                        <input type="text" name="color" class="w-full border rounded p-2">
                    </div>
                </div>
                <div>
                    <label class="block font-medium mb-1">Harga Jual *</label>
                    <input type="number" name="price" min="0" required class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block font-medium mb-1">Foto Produk (Opsional)</label>
                    <input type="file" name="photo" class="w-full text-xs">
                </div>

                <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg font-bold mt-2">Simpan Produk</button>
            </form>
        </div>
    </div>

    <!-- ================= MODAL DETAIL PRODUK ================= -->
    <div x-show="isDetailOpen" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-end sm:items-center justify-center p-0 sm:p-4">
        <div class="bg-white w-full max-w-md rounded-t-2xl sm:rounded-2xl p-5 relative max-h-[90vh] overflow-y-auto">
            <button @click="closeAllModals()" class="absolute top-4 right-4 text-gray-400 font-bold text-xl">&times;</button>

            <h3 class="text-lg font-bold text-gray-800 mb-2" x-text="selectedProduct?.name"></h3>
            
            <template x-if="selectedProduct?.photo">
                <img :src="'/storage/' + selectedProduct?.photo" class="w-full h-40 object-cover rounded-lg mb-3">
            </template>

            <div class="grid grid-cols-2 gap-2 text-xs mb-4 bg-gray-50 p-3 rounded-lg">
                <div><span class="text-gray-400">Kode:</span> <p class="font-semibold" x-text="selectedProduct?.code"></p></div>
                <div><span class="text-gray-400">Ukuran:</span> <p class="font-semibold" x-text="selectedProduct?.size || '-'"></p></div>
                <div><span class="text-gray-400">Jenis:</span> <p class="font-semibold" x-text="selectedProduct?.type || '-'"></p></div>
                <div><span class="text-gray-400">Warna:</span> <p class="font-semibold" x-text="selectedProduct?.color || '-'"></p></div>
                <div><span class="text-gray-400">Harga:</span> <p class="font-semibold text-green-600" x-text="'Rp ' + Number(selectedProduct?.price).toLocaleString('id-ID')"></p></div>
                <div><span class="text-gray-400">Stok Saat Ini:</span> <p class="font-bold text-blue-600 text-sm" x-text="selectedProduct?.stock"></p></div>
            </div>

            <div class="flex gap-2">
                <button @click="openStockPopup('tambah')" class="w-1/2 bg-green-600 text-white py-2 rounded-lg font-semibold text-xs">+ Tambah Stok</button>
                <button @click="openStockPopup('kurang')" class="w-1/2 bg-red-600 text-white py-2 rounded-lg font-semibold text-xs">- Kurangi Stok</button>
            </div>
        </div>
    </div>

    <!-- ================= POPUP MINI STOK (+/-) ================= -->
    <div x-show="isStockPopupOpen" x-cloak class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-xs rounded-2xl p-4 text-center">
            <h4 class="font-bold text-sm mb-3" x-text="stockAction === 'tambah' ? 'Tambah Stok' : 'Kurangi Stok'"></h4>
            
            <form :action="'/products/' + selectedProduct?.id + '/adjust-stock'" method="POST">
                @csrf
                <input type="hidden" name="action" :value="stockAction">
                
                <div class="flex items-center justify-center gap-3 mb-4">
                    <button type="button" @click="stockAmount = Math.max(1, stockAmount - 1)" class="w-10 h-10 bg-gray-200 rounded-full font-bold text-lg">-</button>
                    <input type="number" name="amount" x-model="stockAmount" min="1" class="w-16 text-center text-lg font-bold border rounded-lg py-1">
                    <button type="button" @click="stockAmount++" class="w-10 h-10 bg-gray-200 rounded-full font-bold text-lg">+</button>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg font-bold text-xs">Selesai</button>
            </form>
        </div>
    </div>

    <!-- ================= MODAL EDIT PRODUK ================= -->
    <div x-show="isEditOpen" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-2xl p-5 relative max-h-[90vh] overflow-y-auto">
            <button @click="closeAllModals()" class="absolute top-4 right-4 text-gray-400 font-bold">&times;</button>
            <h3 class="text-base font-bold mb-3">Edit Produk</h3>

            <form :action="'/products/' + selectedProduct?.id" method="POST" enctype="multipart/form-data" class="space-y-3 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-medium mb-1">Nama Produk</label>
                    <input type="text" name="name" :value="selectedProduct?.name" required class="w-full border rounded p-2">
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block font-medium mb-1">Kode</label>
                        <input type="text" name="code" :value="selectedProduct?.code" required class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Stok</label>
                        <input type="number" name="stock" :value="selectedProduct?.stock" required class="w-full border rounded p-2">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="block font-medium mb-1">Ukuran</label>
                        <input type="text" name="size" :value="selectedProduct?.size" class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Jenis</label>
                        <input type="text" name="type" :value="selectedProduct?.type" class="w-full border rounded p-2">
                    </div>
                    <div>
                        <label class="block font-medium mb-1">Warna</label>
                        <input type="text" name="color" :value="selectedProduct?.color" class="w-full border rounded p-2">
                    </div>
                </div>
                <div>
                    <label class="block font-medium mb-1">Harga Jual</label>
                    <input type="number" name="price" :value="selectedProduct?.price" required class="w-full border rounded p-2">
                </div>
                <!-- Foto Produk -->
                <div>
                    <label for="image" class="block text-xs font-semibold text-gray-700 mb-1">Foto Produk (Opsional)</label>
                    <input type="file" name="image" id="image" accept="image/*"
                        class="block w-full text-xs text-gray-500 border border-gray-300 rounded-xl p-1.5 focus:outline-none focus:ring-2 focus:ring-blue-500
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-lg file:border-0
                        file:text-xs file:font-semibold
                        file:bg-blue-50 file:text-blue-700
                        hover:file:bg-blue-100 file:cursor-pointer transition">
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg font-bold mt-2">Simpan Perubahan</button>
            </form>
        </div>
    </div>

    <!-- ================= MODAL TRANSFER PRODUK ================= -->
    <div x-show="isTransferOpen" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-2xl p-5 relative max-h-[90vh] overflow-y-auto">
            <button @click="closeAllModals()" class="absolute top-4 right-4 text-gray-400 font-bold">&times;</button>
            <h3 class="text-base font-bold mb-3">Transfer Produk / Stok</h3>

            <form action="{{ route('transfer.process', $warehouse->id) }}" method="POST" class="space-y-3 text-xs">
                @csrf
                
                <div>
                    <label class="block font-medium mb-1">Pilih Produk Yang Dikirim</label>
                    <select name="source_product_id" x-model="transferSourceId" class="w-full border rounded p-2" required>
                        <option value="">-- Pilih Produk --</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}">{{ $p->name }} (Stok: {{ $p->stock }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-medium mb-1">Jumlah Unit Transfer</label>
                    <input type="number" name="qty" min="1" value="1" required class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block font-medium mb-1">Gudang Tujuan</label>
                    <select name="target_warehouse_id" x-model="targetWarehouseId" @change="fetchTargetProducts()" class="w-full border rounded p-2" required>
                        <option value="">-- Pilih Gudang Tujuan --</option>
                        @foreach(auth()->user()->warehouses->where('id', '!=', $warehouse->id) as $w)
                            <option value="{{ $w->id }}">{{ $w->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div x-show="targetWarehouseId" class="space-y-2 border-t pt-2">
                    <label class="block font-medium">Opsi Produk di Gudang Tujuan:</label>
                    
                    <div class="flex gap-4">
                        <label class="flex items-center gap-1 cursor-pointer">
                            <input type="radio" name="mode" value="merge" x-model="transferMode" @change="fetchTargetProducts()">
                            <span>Gabung ke Produk Ada</span>
                        </label>
                        <label class="flex items-center gap-1 cursor-pointer">
                            <input type="radio" name="mode" value="new" x-model="transferMode">
                            <span>Buat Produk Baru</span>
                        </label>
                    </div>

                    <div x-show="transferMode === 'merge'" class="mt-2">
                        <label class="block font-medium mb-1">Cari & Pilih Produk Target:</label>
                        <input type="text" x-model="searchQuery" @input.debounce.300ms="fetchTargetProducts()" placeholder="Ketik nama/kode produk target..." class="w-full border rounded p-2 mb-1">
                        
                        <select name="target_product_id" class="w-full border rounded p-2" :required="transferMode === 'merge'">
                            <option value="">-- Pilih Hasil Pencarian --</option>
                            <template x-for="item in targetProductsList" :key="item.id">
                                <option :value="item.id" x-text="item.name + ' (' + item.code + ') - Stok: ' + item.stock"></option>
                            </template>
                        </select>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg font-bold mt-2">Proses Transfer</button>
            </form>
        </div>
    </div>

    <!-- Bottom Fixed Navigation Bar -->
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t p-3 flex justify-center gap-3 z-40 max-w-md mx-auto">
        <a href="{{ route('history.index', $warehouse->id) }}" class="w-1/2 text-center bg-gray-800 text-white py-2.5 rounded-xl text-xs font-semibold">History</a>
        <button @click="openTransferModal()" class="w-1/2 bg-blue-600 text-white py-2.5 rounded-xl text-xs font-semibold">Transfer Produk</button>
    </div>

</div>

<!-- Alpine.js Script & Handling Back Button -->
<script>
function productApp() {
    return {
        isDetailOpen: false,
        isStockPopupOpen: false,
        isEditOpen: false,
        isCreateOpen: false,
        isTransferOpen: false,
        selectedProduct: null,
        stockAction: 'tambah',
        stockAmount: 1,
        transferSourceId: '',
        targetWarehouseId: '',
        transferMode: 'merge',
        searchQuery: '',
        targetProductsList: [],

        async fetchTargetProducts() {
            if (!this.targetWarehouseId || this.transferMode !== 'merge') return;
            
            let res = await fetch(`/warehouses/${this.targetWarehouseId}/target-products?q=${this.searchQuery}`);
            this.targetProductsList = await res.json();
        },

        // Helper terpusat untuk pushState tombol Back HP
        triggerPushState() {
            window.history.pushState({ modalOpen: true }, "");
        },

        openDetailModal(product) {
            this.selectedProduct = product;
            this.isDetailOpen = true;
            this.triggerPushState();
        },

        openEditModal(product) {
            this.selectedProduct = product;
            this.isEditOpen = true;
            this.triggerPushState();
        },

        openCreateModal() {
            this.isCreateOpen = true;
            this.triggerPushState();
        },

        openTransferModal() {
            this.isTransferOpen = true;
            this.triggerPushState();
        },

        openStockPopup(action) {
            this.stockAction = action;
            this.stockAmount = 1;
            this.isStockPopupOpen = true;
        },

        closeAllModals() {
            this.isDetailOpen = false;
            this.isStockPopupOpen = false;
            this.isEditOpen = false;
            this.isCreateOpen = false;
            this.isTransferOpen = false;
        },

        init() {
            // Ketika tombol Back HP/Browser ditekan, tutup seluruh modal yang terbuka
            window.addEventListener('popstate', () => {
                this.closeAllModals();
            });
        }
    }
}
</script>
@endsection