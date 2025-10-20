<x-app-layout>
    <div class="max-w-7xl mx-auto mt-12 sm:px-6 lg:px-8 space-y-6">
        {{-- Daftar Pesanan --}}
        <div class="bg-white rounded-2xl shadow-lg p-6 overflow-x-auto">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Daftar Pesanan</h2>

            <table class="w-full text-sm text-left text-gray-700">
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs font-semibold">
                    <tr>
                        <th class="px-6 py-3">Pesanan</th>
                        <th class="px-6 py-3">Pembeli</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Pembayaran</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse ($pesanan as $z)
                        <tr class="hover:bg-gray-50 transition duration-300 ease-in-out">
                            
                            {{-- PRODUK --}}
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900 text-sm">
                                    {{ $z->product->nama ?? 'Produk tidak ditemukan' }}
                                </div>
                                <div class="text-gray-500 text-xs mt-1">
                                    {{ $z['jumlah'] }} pcs • 
                                    <span class="text-green-600 font-semibold">
                                        Rp {{ number_format($z->total_harga, 0, ',', '.') }}
                                    </span>
                                </div>
                            </td>

                            {{-- PEMBELI --}}
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900 text-sm">
                                    {{ $z['nama_pemesan'] }}
                                </div>
                                <div class="text-gray-500 text-xs mt-1 truncate max-w-xs">
                                    {{ $z['alamat'] }}
                                </div>
                            </td>

                            {{-- STATUS --}}
                            <td class="px-6 py-4">
                                @php
                                    $statusColors = [
                                        'Pending' => 'text-orange-700 bg-orange-100 border-orange-300',
                                        'Diproses' => 'text-blue-700 bg-blue-100 border-blue-300',
                                        'Dikirim' => 'text-yellow-700 bg-yellow-100 border-yellow-300',
                                        'Selesai' => 'text-green-700 bg-green-100 border-green-300',
                                        'Dibatalkan' => 'text-red-700 bg-red-100 border-red-300',
                                    ];
                                @endphp
                                <span class="px-3 py-1 text-xs font-semibold rounded-full border 
                                    {{ $statusColors[$z['status']] ?? 'text-gray-700 bg-gray-100 border-gray-300' }}">
                                    {{ $z['status'] }}
                                </span>
                            </td>

                            {{-- PEMBAYARAN --}}
                            <td class="px-6 py-4 font-semibold text-gray-900 text-sm">
                                {{ $z['metode_pembayaran'] }}
                            </td>

                            {{-- AKSI --}}
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('pemesanan.show', $z->id) }}" 
                                   class="inline-block text-blue-600 hover:text-blue-800 font-medium text-sm">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-gray-500 text-sm">
                                <div class="flex flex-col items-center justify-center space-y-2">
                                    <span class="text-4xl">📭</span>
                                    <p class="text-gray-500">Belum ada pesanan saat ini</p>
                                    <span class="text-gray-400 text-xs">
                                        Kamu akan melihat data pesanan muncul di sini setelah ada transaksi.
                                    </span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-app-layout>
