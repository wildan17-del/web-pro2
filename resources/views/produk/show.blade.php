<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Detail Data Produk
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                <!-- Nama Produk -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-black">
                        Nama Produk
                    </label>

                    <p class="mt-1 text-gray-800">
                        {{ $produk->nama }}
                    </p>
                </div>

                <!-- Kategori -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-black">
                       Kategori Produk
                    </label>

                <p class="mt-1 text-gray-800">
                    {{-- Menggunakan ?-> agar jika kategori kosong, aplikasi tidak eror --}}
                    {{ $produk->kategori?->nama ?? 'Tidak Ada Kategori' }}
                </p>
                </div>

                <!-- Qty -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-black">
                        Qty Awal
                    </label>

                    <p class="mt-1 text-gray-800">
                        {{ $produk->qty }}
                    </p>
                </div>

                <!-- Harga Jual -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-black">
                        Harga Jual
                    </label>

                    <p class="mt-1 text-gray-800">
                        {{ $produk->harga_jual }}
                    </p>
                </div>

                <!-- Harga Beli -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-black">
                        Harga Beli
                    </label>

                    <p class="mt-1 text-gray-800">
                        {{ $produk->harga_beli }}
                    </p>
                </div>

                <!-- Tombol -->
                <div>
                    <a href="{{ route('produk.index') }}"
                       class="bg-yellow-500 hover:bg-yellow-600 text-black px-5 py-2 rounded">
                        Data Produk
                    </a>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>