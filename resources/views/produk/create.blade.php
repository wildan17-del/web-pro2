<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Data Produk
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('produk.store') }}" method="POST">
                    @csrf

                    <!-- Nama Produk -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Nama Produk
                        </label>

                        <input type="text"
                               name="nama"
                               class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full">
                    </div>

                    <!-- Kategori -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Kategori Produk
                        </label>

                    <select name="kategori_id"
                            class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full">

                        <option value="">Pilih Kategori</option>

                        @foreach ($kategori as $k)
                            <option value="{{ $k->id }}">
                                {{ $k->nama }}
                            </option>
                        @endforeach

                    </select>
                    </div>

                    <!-- Qty -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Qty Awal
                        </label>

                        <input type="text"
                               name="qty"
                               class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full">
                    </div>

                    <!-- Harga Jual -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Harga Jual
                        </label>

                        <input type="text"
                               name="harga_jual"
                               class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full">
                    </div>

                    <!-- Harga Beli -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">
                            Harga Beli
                        </label>

                        <input type="text"
                               name="harga_beli"
                               class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full">
                    </div>

                    <!-- Tombol -->
                    <div class="mt-6">
                        <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Simpan
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>