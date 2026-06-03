<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Edit Data Produk
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('produk.update', $produk->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Nama Produk -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-black mb-1">
                            Nama Produk
                        </label>

                        <input type="text"
                               name="nama"
                               value="{{ $produk->nama }}"
                               class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-black">
                    </div>

                    <!-- Kategori -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-black mb-1">
                            Kategori Produk
                        </label>

                        <select name="kategori_id"
                                class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-black">

                            <option value="">Pilih Kategori</option>

                            @foreach ($kategori as $k)
                                <option value="{{ $k->id }}"
                                    @if ($produk->kategori_id == $k->id) selected @endif>
                                    {{ $k->nama }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <!-- Qty -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-black mb-1">
                            Qty Awal
                        </label>

                        <input type="text"
                               name="qty"
                               value="{{ $produk->qty }}"
                               class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-black">
                    </div>

                    <!-- Harga Jual -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-black mb-1">
                            Harga Jual
                        </label>

                        <input type="text"
                               name="harga_jual"
                               value="{{ $produk->harga_jual }}"
                               class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-black">
                    </div>

                    <!-- Harga Beli -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-black mb-1">
                            Harga Beli
                        </label>

                        <input type="text"
                               name="harga_beli"
                               value="{{ $produk->harga_beli }}"
                               class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 text-black">
                    </div>

                    <!-- Tombol -->
                    <div>
                        <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-black px-5 py-2 rounded">
                            Perbaharui Data
                        </button>
                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>