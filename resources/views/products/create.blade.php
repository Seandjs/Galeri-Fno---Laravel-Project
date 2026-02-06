<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Karya</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-300">

    <div class="max-w-4xl mx-auto mt-10 mb-10 px-4">
        <a href="{{ route('products.index') }}"
            class="inline-block mb-4 px-4 py-2 border-2 border-green-600 bg-white text-green-600 rounded hover:bg-green-600 hover:text-white hover:scale-105 transition-all">
            Kembali ke Galeri
        </a>
        <div class="bg-white shadow rounded-lg p-6">

            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- IMAGE -->
                <div class="mb-4">
                    <label class="block font-semibold mb-2">Gambar</label>
                    <input type="file"
                        name="gambar"
                        class="w-full border rounded px-3 py-2
                           @error('gambar') border-red-500 @enderror focus:bg-[#e2f3ff]">
                    @error('gambar')
                    <div class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <!-- TITLE -->
                <div class="mb-4">
                    <label class="block font-semibold mb-2">Judul</label>
                    <input type="text"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan Judul Karya"
                        class="w-full border rounded px-3 py-2
                           @error('nama') border-red-500 @enderror focus:bg-[#e2f3ff]">

                    @error('nama')
                    <div class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <!-- KATEGORI -->
                <div class="mb-4">
                    <label class="block font-semibold mb-2">Kategori</label>
                    <input type="text"
                        name="kategori"
                        value="{{ old('kategori') }}"
                        placeholder="Masukkan Kategori Karya"
                        class="w-full border rounded px-3 py-2
                           @error('kategori') border-red-500 @enderror focus:bg-[#e2f3ff]">

                    @error('kategori')
                    <div class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <!-- DESCRIPTION -->
                <div class="mb-4">
                    <label class="block font-semibold mb-2">Deskripsi</label>
                    <textarea name="deskripsi"
                        rows="5"
                        placeholder="Masukkan Deskripsi Karya"
                        class="w-full border rounded px-3 py-2
                              @error('deskripsi') border-red-500 @enderror focus:bg-[#e2f3ff]">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                    <div class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </div>
                    @enderror
                </div>

                <!-- PRICE & STOCK -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block font-semibold mb-2">Harga</label>
                        <input type="number"
                            name="harga"
                            value="{{ old('harga') }}"
                            placeholder="Masukkan Harga Karya"
                            class="w-full border rounded px-3 py-2
                               @error('harga') border-red-500 @enderror focus:bg-[#e2f3ff]">

                        @error('harga')
                        <div class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>

                    <div>
                        <label class="block font-semibold mb-2">Stok</label>
                        <input type="number"
                            name="stok"
                            value="{{ old('stok') }}"
                            placeholder="Masukkan Stok Karya"
                            class="w-full border rounded px-3 py-2
                               @error('stok') border-red-500 @enderror focus:bg-[#e2f3ff]">

                        @error('stok')
                        <div class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>

                <!-- BUTTON -->
                <div class="flex gap-3">
                    <button type="submit"
                        class="px-5 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 hover:scale-105 transition-all">
                        Simpan
                    </button>

                    <button type="reset"
                        class="px-5 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600 hover:scale-105 transition-all">
                        Reset
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- CKEditor -->
    <script src="https://cdn.ckeditor.com/4.13.1/standard/ckeditor.js"></script>
    <script>
        CKEDITOR.replace('deskripsi');
    </script>

</body>

</html>