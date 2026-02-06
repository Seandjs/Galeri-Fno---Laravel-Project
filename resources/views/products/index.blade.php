<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Galeri fno</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-300">

    <div class="max-w-7xl mx-auto mt-10 px-4">
        <div class="bg-white shadow rounded-lg p-6">

            <div class="text-center mb-6">
                <h3 class="text-2xl font-bold ">Galeri Fano</h3>
                <h5 class="text-sm mt-2">
                    <a href="https://instagram.com/sean_ddd" class="text-blue-600 hover:text-black hover:underline">
                        IG Fanu
                    </a>
                </h5>
                <hr class="mt-4">
            </div>

            <a href="{{ route('products.create') }}"
                class="inline-block mb-4 px-4 py-2 border-2 border-green-600 bg-white text-green-600 rounded hover:bg-green-600 hover:text-white hover:scale-105 transition-all">
                Tambah Karya
            </a>

            <div class="overflow-x-auto">
                @php
                $colors = [
                'bg-red-200',
                'bg-orange-200',
                'bg-amber-200',
                'bg-yellow-200',
                'bg-lime-200',
                'bg-green-200',
                'bg-emerald-200',
                'bg-teal-200',
                'bg-cyan-200',
                'bg-sky-200',
                'bg-blue-200',
                'bg-indigo-200',
                'bg-violet-200',
                'bg-purple-200',
                'bg-fuchsia-200',
                'bg-pink-200',
                'bg-rose-200',
                'bg-red-100',
                'bg-orange-100',
                'bg-yellow-100',
                'bg-green-100',
                'bg-teal-100',
                'bg-cyan-100',
                'bg-blue-100',
                'bg-indigo-100',
                'bg-purple-100',
                ];
                @endphp

                <table class="min-w-full border border-gray-300">
                    <thead class="bg-blue-400 text-white">
                        <tr>
                            <th class="border px-4 py-2">Gambar</th>
                            <th class="border px-4 py-2">Judul</th>
                            <th class="border px-4 py-2">Kategori</th>
                            <th class="border px-4 py-2">Harga</th>
                            <th class="border px-4 py-2">Stok</th>
                            <th class="border px-4 py-2 w-1/5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                        <tr class="text-center">
                            <td class="border px-4 py-2 w-52 aspect-square overflow-hidden rounded">
                                <img src="{{ asset('/storage/products/'.$product->gambar) }}"
                                    class="overflow-hidden aspect-square mx-auto rounded w-full h-full object-cover hover:scale-105 transition-all border border-black">
                            </td>
                            <td class="border px-4 py-2 font-bold">
                                {{ $product->nama }}
                            </td>

                            @php
                            $firstChar = strtoupper(substr($product->kategori, 0, 1));
                            $index = ord($firstChar) - 65; // A = 0
                            @endphp

                            <td class="border px-4 py-2">
                                <span class="inline-block px-3 py-1 rounded-full text-sm font-medium border border-black
                                {{ $colors[$index] ?? 'bg-gray-200 text-gray-700' }}">
                                    {{ $product->kategori }}
                                </span>
                            </td>
                            <td class="border px-4 py-2">
                                {{ "Rp " . number_format($product->harga,2,',','.') }}
                            </td>
                            <td class="border px-4 py-2">
                                {{ $product->stok }}
                            </td>
                            <td class="border px-4 py-2">
                                <form onsubmit="return confirm('Apakah Anda Yakin ?');"
                                    action="{{ route('products.destroy', $product->id) }}"
                                    method="POST"
                                    class="flex justify-center gap-2">

                                    <a href="{{ route('products.show', $product->id) }}"
                                        class="px-3 py-1 border border-gray-800 text-gray-800 rounded text-sm hover:bg-gray-800 hover:text-white hover:scale-105 transition-all">
                                        SHOW
                                    </a>

                                    <a href="{{ route('products.edit', $product->id) }}"
                                        class="px-3 py-1 border border-blue-600 text-blue-600 rounded text-sm hover:bg-blue-700 hover:text-white hover:scale-105 transition-all">
                                        EDIT
                                    </a>

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="px-3 py-1 border border-red-600 bg-white text-red-600 rounded text-sm hover:bg-red-700 hover:text-white hover:scale-105 transition-all">
                                        HAPUS
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center p-4 text-red-600">
                                Data Produk belum ada.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $products->links() }}
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        //message with sweetalert
        if (session('success'))
            Swal.fire({
                icon: "success",
                title: "BERHASIL",
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000
            });
        elseif(session('error'))
        Swal.fire({
            icon: "error",
            title: "GAGAL!",
            text: "{{ session('error') }}",
            showConfirmButton: false,
            timer: 2000
        });
        endif
    </script>

</body>

</html>