<x-app-layout>
    <div class="min-h-screen bg-gray-50 pt-24">
        <div class="container mx-auto px-6 py-12 max-w-5xl relative z-10">
            <div class="text-center mb-16">
                <h1 class="text-6xl font-black text-black mb-6">Edit Produk</h1>
            </div>

            <div class="bg-white shadow-xl rounded-3xl p-10 border border-gray-200">
                @if ($errors->any())
                    <div class="mb-8 bg-red-50 border border-red-300 rounded-2xl p-6">
                        <h3 class="text-red-600 font-bold text-lg mb-3">Terjadi Kesalahan:</h3>
                        <ul class="list-disc pl-6 text-red-500 text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('produk.update', $items->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <!-- GRID 2 KOLOM -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                        <!-- ITEM FIELD -->
                        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5">
                            <label class="block text-gray-700 font-semibold mb-2">Nama Produk</label>
                            <input type="text" name="nama" value="{{ $items->nama }}"
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-black focus:outline-none bg-gray-50">
                        </div>

                        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5">
                            <label class="block text-gray-700 font-semibold mb-2">Harga Produk</label>
                            <input type="number" name="harga" value="{{ $items->harga }}"
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-black focus:outline-none bg-gray-50">
                        </div>

                        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5">
                            <label class="block text-gray-700 font-semibold mb-2">Stok Produk</label>
                            <input type="number" name="stok" value="{{ $items->stok }}"
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-black focus:outline-none bg-gray-50">
                        </div>

                        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5">
                            <label class="block text-gray-700 font-semibold mb-2">Status Barang</label>
                            <input type="text" name="status" value="{{ $items->status }}" readonly
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-black focus:outline-none bg-gray-50">
                        </div>

                        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5">
                            <label class="block text-gray-700 font-semibold mb-2">Catatan</label>
                            <textarea name="deskripsi" rows="2"
                                class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-black focus:outline-none bg-gray-50">{{ $items->deskripsi }}</textarea>
                        </div>
                    </div>


                    <!-- GAMBAR PRODUK -->
                    <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-5">
                        <label for="gambar" class="block text-gray-700 font-semibold mb-3">Gambar Produk</label>

                        <!-- Custom Upload Button -->
                        <label for="gambar"
                            class="flex items-center justify-center w-full px-4 py-3 border border-gray-300 rounded-xl bg-gray-50 text-gray-700 font-medium cursor-pointer hover:bg-gray-100 transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-gray-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 8l-3-3m3 3l3-3" />
                            </svg>
                            Pilih Gambar
                        </label>
                        <input type="file" name="gambar" id="gambar" class="hidden" onchange="previewImage(event)">

                        <!-- Preview Gambar -->
                        @if($items->gambar)
                            <div id="preview-container" class="mt-6 flex flex-col items-center">
                                <p class="text-gray-600 text-sm italic mb-2">Gambar Saat Ini:</p>
                                <div
                                    class="w-56 h-56 rounded-3xl overflow-hidden shadow-md border border-gray-200 bg-gray-50">
                                    <img id="preview-image" src="{{ asset($items->gambar) }}" alt="Gambar Produk"
                                        class="w-full h-full object-cover">
                                </div>
                            </div>
                        @else
                            <div id="preview-container" class="mt-6 hidden flex flex-col items-center">
                                <p class="text-gray-600 text-sm italic mb-2">Preview Gambar:</p>
                                <div
                                    class="w-56 h-56 rounded-3xl overflow-hidden shadow-md border border-gray-200 bg-gray-50">
                                    <img id="preview-image" class="w-full h-full object-cover">
                                </div>
                            </div>
                        @endif

                        @error('gambar')
                            <p class="mt-3 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>


                    <!-- BUTTONS -->
                    <div class="flex flex-col sm:flex-row gap-6 pt-8">
                        <button type="submit"
                            class="flex-1 bg-gradient-to-r from-black to-gray-700 text-white px-8 py-5 rounded-2xl font-bold text-lg hover:from-gray-900 hover:to-black transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                            SIMPAN
                        </button>
                        <a href="/seller"
                            class="flex-1 text-center bg-gray-100 border border-gray-300 text-black px-8 py-5 rounded-2xl font-bold text-lg hover:bg-gray-200 transition-all duration-300">
                            CANCEL
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SCRIPT PREVIEW -->
    <script>
        function previewImage(event) {
            const input = event.target;
            const previewContainer = document.getElementById('preview-container');
            const previewImage = document.getElementById('preview-image');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    previewImage.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</x-app-layout>