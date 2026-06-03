<x-app-layout>
    <x-slot name="header">
        <h2 class=" bg: font-semibold text-xl text-white leading-tight">
            Data Produk
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="flex justify-between items-center mb-4">
                    <a href="{{ route('produk.create') }}"
                       class="bg-blue-500 hover:bg-blue-600 text-black px-4 py-2 rounded text-sm">
                        Tambah Produk
                    </a>

                    <p class="text-sm text-black-600">Data produk</p>
                </div>

                <table class="w-full text-sm border-collapse">
                    <thead>
                        <tr class="border-b">
                            <th class="px-3 py-2 text-left">No</th>
                            <th class="px-3 py-2 text-left">Nama</th>
                            <th class="px-3 py-2 text-left">Kategori</th>
                            <th class="px-3 py-2 text-left">Qty</th>
                            <th class="px-3 py-2 text-left">Harga Beli</th>
                            <th class="px-3 py-2 text-left">Harga Jual</th>
                            <th class="px-3 py-2 text-left">Dibuat Pada</th>
                            <th class="px-3 py-2 text-left">Diedit Pada</th>
                            <th class="px-3 py-2 text-center" colspan="3">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($produk as $i => $p)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-3 py-2">{{ $i + 1 }}</td>
                            <td class="px-3 py-2">{{ $p->nama }}</td>
                            <td class="px-3 py-2">{{ $p->kategori->nama ?? '-' }}</td>
                            <td class="px-3 py-2">{{ $p->qty }}</td>
                            <td class="px-3 py-2">{{ $p->harga_beli }}</td>
                            <td class="px-3 py-2">{{ $p->harga_jual }}</td>
                            <td class="px-3 py-2">{{ $p->created_at }}</td>
                            <td class="px-3 py-2">{{ $p->updated_at }}</td>

                            <td class="px-2 py-2">
                                <a href="{{ route('produk.show', $p->id) }}"
                                   class="inline-block bg-yellow hover:bg-yellow-600 text-black px-3 py-1 rounded text-xs">
                                    Detail
                                </a>
                            </td>

                            <td class="px-2 py-2">
                                <a href="{{ route('produk.edit', $p->id) }}"
                                   class="inline-block bg-green hover:bg-green-600 text-black px-3 py-1 rounded text-xs">
                                    Edit
                                </a>
                            </td>

                            <td class="px-2 py-2">
                                <form action="{{ route('produk.destroy', $p->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="inline-block bg-red hover:bg-red-600 text-black px-3 py-1 rounded text-xs">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>

        </div>
    </div>
</x-app-layout>