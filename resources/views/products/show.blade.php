<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $product->nama }} | Galeri Fno</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-200">


    <div class="max-w-7xl mx-auto mt-10 mb-10 px-4">
        <div class="mb-4">
            <a href="{{ route('products.index') }}" class="inline-block mb-4 px-4 py-2 border-2 border-green-600 bg-white text-green-600 rounded hover:bg-green-600 hover:text-white hover:scale-105 transition-all">
                Kembali ke Galeri
            </a>
        </div>

        @php
        $colors = [
        'bg-red-200', 'bg-orange-200', 'bg-amber-200', 'bg-yellow-200',
        'bg-lime-200', 'bg-green-200', 'bg-emerald-200', 'bg-teal-200',
        'bg-cyan-200', 'bg-sky-200', 'bg-blue-200', 'bg-indigo-200',
        'bg-violet-200', 'bg-purple-200', 'bg-fuchsia-200', 'bg-pink-200',
        'bg-rose-200', 'bg-red-100', 'bg-orange-100', 'bg-yellow-100',
        'bg-green-100', 'bg-teal-100', 'bg-cyan-100', 'bg-blue-100',
        'bg-indigo-100', 'bg-purple-100',
        ];

        $firstChar = strtoupper(substr($product->kategori, 0, 1));
        $index = ord($firstChar) - 65; // A = 0
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- IMAGE -->
            <div class="md:col-span-1">
                <div class="bg-white shadow rounded-lg p-4 border border-black hover:scale-105 transition-all">
                    <img src="{{ asset('/storage/products/'.$product->gambar) }}" class="rounded w-full object-cover">
                </div>
                <h3 class="text-2xl font-bold mb-2 border border-black text-center mt-4 p-2 rounded {{ $colors[$index] ?? 'bg-gray-200 text-gray-700' }}">
                    {{ $product->kategori }}
                </h3>
            </div>

            <!-- DETAIL -->
            <div class="md:col-span-2">
                <div class="bg-white shadow rounded-lg p-6">
                    <h3 class="text-2xl font-bold mb-2">
                        {{ $product->nama }}
                    </h3>
                    <hr class="my-4">
                    <p class="text-lg font-semibold text-gray-700 mb-4">
                        {{ "Rp " . number_format($product->harga,2,',','.') }}
                    </p>
                    <div class="prose max-w-none mb-4">
                        {!! $product->deskripsi !!}
                    </div>
                    <hr class="my-4">
                    <p class="font-medium">
                        Stock : <span class="text-gray-700">{{ $product->stok }}</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

</body>

</html>