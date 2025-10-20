<x-app-layout>
    <div class="min-h-screen bg-white pt-24">
        <div class="fixed inset-0 opacity-30">
            <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-black/5 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-black/5 rounded-full blur-3xl animate-pulse" style="animation-delay: -4s;"></div>
        </div>

        <div class="container mx-auto px-6 py-12 max-w-5xl relative z-10">
            <div class="text-center mb-16 animate-fade-in">
                <h1 class="text-6xl font-black text-black mb-6">Tambah Produk</h1>
                <p class="text-black text-xl max-w-3xl mx-auto">
                    Tambahkan produk baru dengan detail yang lengkap agar mudah ditemukan.
                </p>
            </div>

            <div class="relative animate-slide-up">
                <div class="absolute inset-0 bg-gradient-to-r from-black/5 to-gray-500/5 rounded-3xl blur-xl"></div>
                <div class="relative bg-black/5 backdrop-blur-sm border border-black/10 rounded-3xl p-8 lg:p-12">

                    {{-- Error Message --}}
                    @if ($errors->any())
                        <div class="relative mb-8 animate-slide-up">
                            <div class="absolute inset-0 bg-gradient-to-r from-red-500/10 to-pink-500/10 rounded-2xl blur-lg"></div>
                            <div class="relative bg-red-500/10 backdrop-blur-sm border border-red-500/20 rounded-2xl p-6">
                                <div class="flex items-center space-x-3 mb-4">
                                    <div class="w-8 h-8 bg-red-500/20 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <h3 class="text-red-600 font-bold text-lg">Validation Required</h3>
                                </div>
                                <div class="space-y-2">
                                    @foreach ($errors->all() as $error)
                                        <div class="flex items-center space-x-2 text-red-500">
                                            <div class="w-1.5 h-1.5 bg-red-600 rounded-full"></div>
                                            <span class="text-sm">{{ $error }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- FORM --}}
                    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Grid 2 kolom sejajar --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-10">
                            {{-- Nama Produk --}}
                            <div>
                                <label class="flex items-center space-x-2 text-black font-bold text-lg mb-2">
                                    <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                    <span>Nama Produk</span>
                                </label>
                                <input type="text" name="nama" value="{{ old('nama') }}"
                                    placeholder="Masukkan Nama Produk..."
                                    class="w-full bg-black/5 border border-black/20 rounded-2xl px-6 py-4 text-black placeholder-gray-500 focus:border-black focus:bg-black/10 focus:outline-none transition-all duration-300">
                            </div>

                            {{-- Harga Produk --}}
                            <div>
                                <label class="flex items-center space-x-2 text-black font-bold text-lg mb-2">
                                    <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.333 0-2.667.333-4 1v2c1.333-.667 2.667-1 4-1s2.667.333 4 1V9c-1.333-.667-2.667-1-4-1z" />
                                    </svg>
                                    <span>Harga Produk</span>
                                </label>
                                <input type="number" name="harga" value="{{ old('harga') }}"
                                    placeholder="Masukkan Harga Produk..."
                                    class="w-full bg-black/5 border border-black/20 rounded-2xl px-6 py-4 text-black placeholder-gray-500 focus:border-black focus:bg-black/10 focus:outline-none transition-all duration-300">
                            </div>

                            {{-- Stok Produk --}}
                            <div>
                                <label class="flex items-center space-x-2 text-black font-bold text-lg mb-2">
                                    <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                    <span>Stok Produk</span>
                                </label>
                                <input type="number" name="stok" value="{{ old('stok') }}"
                                    placeholder="Masukkan Stok Produk..."
                                    class="w-full bg-black/5 border border-black/20 rounded-2xl px-6 py-4 text-black placeholder-gray-500 focus:border-black focus:bg-black/10 focus:outline-none transition-all duration-300">
                            </div>

                            {{-- Status --}}
                            <div>
                                <label class="flex items-center space-x-2 text-black font-bold text-lg mb-2">
                                    <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                    <span>Status Barang</span>
                                </label>
                                <select name="status"
                                    class="w-full bg-black/5 border border-black/20 rounded-2xl px-6 py-4 text-black focus:border-black focus:bg-black/10 focus:outline-none transition-all duration-300">
                                    <option value="">-- Pilih Status --</option>
                                    <option value="Available" {{ old('status') == 'Available' ? 'selected' : '' }}>Available</option>
                                    <option value="Nonavailable" {{ old('status') == 'Nonavailable' ? 'selected' : '' }}>Not Available</option>
                                </select>
                            </div>
                        </div>

                        {{-- Deskripsi Produk --}}
                        <div class="mb-10">
                            <label class="flex items-center space-x-2 text-black font-bold text-lg mb-2">
                                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                <span>Deskripsi Produk</span>
                            </label>
                            <textarea name="deskripsi" rows="4" placeholder="Masukkan Deskripsi Produk..."
                                class="w-full bg-black/5 border border-black/20 rounded-2xl px-6 py-4 text-black placeholder-gray-500 focus:border-black focus:bg-black/10 focus:outline-none transition-all duration-300">{{ old('deskripsi') }}</textarea>
                        </div>

                        {{-- Upload Gambar --}}
                        <div class="mb-12">
                            <label class="flex items-center space-x-2 text-black font-bold text-lg mb-4">
                                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14" />
                                </svg>
                                <span>Gambar Produk</span>
                            </label>
                            <input type="file" name="gambar" accept="image/*" required
                                class="block w-full bg-black/5 border border-black/20 rounded-2xl p-4 text-black file:mr-4 file:py-2 file:px-6 file:rounded-xl file:border-0 file:bg-black file:text-white hover:file:bg-gray-800 transition-all duration-300" />
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="flex flex-col sm:flex-row gap-6 pt-8">
                            <button type="submit"
                                class="flex-1 bg-gradient-to-r from-black to-gray-700 text-white px-8 py-5 rounded-2xl font-bold text-lg hover:from-gray-900 hover:to-black transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                                ADD PRODUCT
                            </button>
                            <a href="{{ route('seller.index') }}"
                                class="flex-1 text-center bg-black/5 border border-black/20 text-black px-8 py-5 rounded-2xl font-bold text-lg hover:bg-black/10 transition-all duration-300">
                                CANCEL
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
