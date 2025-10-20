<x-app-layout>
    <div class="max-w-7xl mx-auto mt-12 sm:px-6 lg:px-8 space-y-6">
        {{-- Judul Daftar Produk --}}
        <div class="flex bg-white rounded-lg p-6 shadow-lg items-center justify-between mt-4">
            <h2 class="text-2xl font-semibold text-gray-800">
                🛍️ Daftar Produk
            </h2>
            <span class="text-sm text-gray-500">
                Total produk: <b>{{ count($product) }}</b>
            </span>
        </div>

        {{-- Grid Produk --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 py-6">
            @foreach($product as $item)
                <div class="relative bg-white rounded-2xl shadow-lg overflow-hidden hover:scale-105 transform transition duration-300 flex flex-col">
                    
                    {{-- Gambar produk --}}
                    @if($item->gambar)
                        <img src="{{ asset('storage/'.$item->gambar) }}" 
                             alt="{{ $item->nama }}" 
                             class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 flex items-center justify-center bg-gray-200 text-gray-500">
                            No Image
                        </div>
                    @endif

                    {{-- Label Stok --}}
                    @if($item->stok > 10)
                        <span class="absolute top-3 left-3 bg-green-100 text-green-800 text-xs font-semibold px-3 py-1.5 rounded-full z-10 shadow-sm">
                            <i class="fa-solid fa-crown mr-1"></i> Terlaris
                        </span>
                    @elseif($item->stok <= 3)
                        <span class="absolute top-3 left-3 bg-red-100 text-red-800 text-xs font-semibold px-3 py-1.5 rounded-full z-10 shadow-sm">
                            <i class="fa-solid fa-clock mr-1"></i> Hampir Habis
                        </span>
                    @else
                        <span class="absolute top-3 left-3 bg-indigo-100 text-indigo-800 text-xs font-semibold px-3 py-1.5 rounded-full z-10 shadow-sm">
                            <i class="fa-solid fa-sparkles mr-1"></i> Baru
                        </span>
                    @endif

                    {{-- Konten produk --}}
                    <div class="p-5 flex flex-col flex-grow">
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">
                            {{ $item->nama }}
                        </h3>

                        <p class="text-sm text-gray-600 mb-4">
                            Stok: {{ ucfirst($item->stok) }}
                        </p>

                        <p class="text-sm text-gray-600 mb-4">
                            Kondisi: {{ ucfirst($item->status) }}
                        </p>
                        <p class="text-sm text-gray-600 mb-4">
                            Harga: Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </p>
                        <p class="text-sm text-gray-600 mb-4 line-clamp-2">
                            Deskripsi: {{ ucfirst($item->deskripsi) }}
                        </p>

                        {{-- Tombol Beli --}}
                        <div class="mt-auto">
                            <a href="{{ route('form.show', $item->id) }}"
                               class="block w-full text-center px-4 py-2 bg-black text-white font-medium rounded-lg hover:bg-black transition">
                                Beli
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</x-app-layout>
