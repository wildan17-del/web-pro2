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
                        <label class="block font-medium text-sm text-gray-700 mb-1">
                            Nama Produk
                        </label>

                        <input type="text"
                               name="nama"
                               value="{{ old('nama') }}"
                               class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full">

                        @if ($errors->has('nama'))
                            <span class="inline-block mt-1 px-2 py-1 text-xs font-semibold text-white bg-red-600 rounded">
                                {{ $errors->first('nama') }}
                            </span>
                        @endif
                    </div>

                    <!-- Kategori Produk -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-1">
                            Kategori Produk
                        </label>

                        <select name="kategori_id"
                                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full">

                            <option value="">Pilih Kategori</option>

                            @foreach ($kategori as $k)
                                <option value="{{ $k->id }}"
                                    {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama }}
                                </option>
                            @endforeach

                        </select>

                        @if ($errors->has('kategori_id'))
                            <span class="inline-block mt-1 px-2 py-1 text-xs font-semibold text-white bg-red-600 rounded">
                                {{ $errors->first('kategori_id') }}
                            </span>
                        @endif
                    </div>

                    <!-- Qty Awal -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-1">
                            Qty Awal
                        </label>

                        <input type="text"
                               name="qty"
                               value="{{ old('qty') }}"
                               class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full">

                        @if ($errors->has('qty'))
                            <span class="inline-block mt-1 px-2 py-1 text-xs font-semibold text-white bg-red-600 rounded">
                                {{ $errors->first('qty') }}
                            </span>
                        @endif

                        @error('qty')
                            <span class="inline-block mt-1 px-2 py-1 text-xs text-white bg-red-600 rounded">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Harga Jual -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-1">
                            Harga Jual
                        </label>

                        <input type="text"
                               name="harga_jual"
                               value="{{ old('harga_jual') }}"
                               class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full">

                        @if ($errors->has('harga_jual'))
                            <span class="inline-block mt-1 px-2 py-1 text-xs font-semibold text-white bg-red-600 rounded">
                                {{ $errors->first('harga_jual') }}
                            </span>
                        @endif
                    </div>

                    <!-- Harga Beli -->
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700 mb-1">
                            Harga Beli
                        </label>

                        <input type="text"
                               name="harga_beli"
                               value="{{ old('harga_beli') }}"
                               class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full">

                        @if ($errors->has('harga_beli'))
                            <span class="inline-block mt-1 px-2 py-1 text-xs font-semibold text-white bg-red-600 rounded">
                                {{ $errors->first('harga_beli') }}
                            </span>
                        @endif
                    </div>

                    <!-- Tombol Simpan -->
                    <div class="mt-6">
                        <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Simpan
                        </button>

                        <a href="{{ route('produk.index') }}"
                           class="ml-2 bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>

        </div>
    </div>

</x-app-layout>