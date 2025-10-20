<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.css" rel="stylesheet" />
</head>
<body class="bg-white text-gray-900">

<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Section Kelola Produk --}}
            <div class="bg-white from-white to-indigo-50 rounded-lg shadow-lg p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-Black mb-1">Kelola Produk</h1>
                        <p class="text-sm text-black">Tambah dan atur produk kamu di sini</p>
                    </div>
                    <a href="{{ route('produk.create') }}" 
                        class="px-6 py-3 bg-black text-white font-semibold rounded-lg shadow-lg 
                               hover:shadow-[0_0_25px_rgba(0,0,0,0.4)] hover:scale-105 active:scale-95 
                               transition-all duration-300">
                        + Tambah Produk
                    </a>
                </div>
            </div>

            {{-- Section Daftar Produk --}}
            <div class="bg-white shadow rounded-lg p-6">
                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-3 rounded mb-4 text-center">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
                    <thead>
                        <tr class="bg-gray-100 text-center text-Black">
                            <th class="border p-2">ID</th>
                            <th class="border p-2">Nama</th>
                            <th class="border p-2">Harga</th>
                            <th class="border p-2">Stok</th>
                            <th class="border p-2">Status</th>
                            <th class="border p-2">Deskripsi</th>
                            <th class="border p-2">Gambar</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $p)
                            <tr class="text-center hover:bg-gray-50 transition">
                                <td class="border p-2">{{ $p->id }}</td>
                                <td class="border p-2">{{ $p->nama }}</td>
                                <td class="border p-2">{{ $p->harga }}</td>
                                <td class="border p-2">{{ $p->stok }}</td>
                                <td class="border p-2">{{ $p->status }}</td>
                                <td class="border p-2">{{ $p->deskripsi }}</td>
                                <td class="border p-2">
                                    @if($p->gambar)
                                        <img src="{{ asset($p->gambar) }}" alt="gambar" class="h-16 mx-auto rounded-md">
                                    @else
                                        <span class="text-gray-500">Tidak ada gambar</span>
                                    @endif
                                </td>
                                <td class="border p-2">
                                    <div class="flex justify-center space-x-2">
                                        <a href="{{ route('produk.edit', $p->id) }}"
                                           class="bg-blue-400 hover:bg-blue-500 text-white px-3 py-1 rounded-lg shadow-md transition duration-200">
                                            Edit
                                        </a>

                                        <form action="{{ route('produk.destroy', $p->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin mau dihapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-red-400 hover:bg-red-500 text-white px-3 py-1 rounded-lg shadow-md transition duration-200">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-gray-700 p-4">Belum ada Produk</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>
</body>
</html>
