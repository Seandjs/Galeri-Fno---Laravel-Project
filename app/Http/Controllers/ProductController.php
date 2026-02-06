<?php

namespace App\Http\Controllers;

//import model product
use App\Models\Product;

//import return type View
use Illuminate\View\View;

//import return type redirectResponse
use Illuminate\Http\RedirectResponse;

//import Http Request
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function index(): View
    {
        //get all products
        $products = Product::latest()->paginate(10);

        //render view with products
        return view('products.index', compact('products'));
    }

    /**
     * create
     *
     * @return View
     */
    public function create(): View
    {
        return view('products.create');
    }

    /**
     * store
     *
     * @param  mixed $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        //validate form
        $request->validate([
            'gambar'         => 'required|image|mimes:jpeg,jpg,png|max:9999',
            'nama'         => 'required|min:5',
            'deskripsi'   => 'required|min:10',
            'harga'         => 'required|numeric',
            'kategori'         => 'required|min:1',
            'stok'         => 'required|numeric'
        ]);

        //upload image
        $image = $request->file('gambar');
        $image->storeAs('products', $image->hashName());

        //create product
        Product::create([
            'gambar'         => $image->hashName(),
            'nama'         => $request->nama,
            'deskripsi'   => $request->deskripsi,
            'harga'         => $request->harga,
            'kategori'         => $request->kategori,
            'stok'         => $request->stok
        ]);

        //redirect to index
        return redirect()->route('products.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }
    /**
     * show
     *
     * @param  mixed $id
     * @return View
     */
    public function show(string $id): View
    {
        //get product by ID
        $product = Product::findOrFail($id);

        //render view with product
        return view('products.show', compact('product'));
    }
    /**
     * edit
     *
     * @param  mixed $id
     * @return View
     */
    public function edit(string $id): View
    {
        //get product by ID
        $product = Product::findOrFail($id);

        //render view with product
        return view('products.edit', compact('product'));
    }

    /**
     * update
     *
     * @param  mixed $request
     * @param  mixed $id
     * @return RedirectResponse
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //validate form
        $request->validate([
            'gambar'         => 'image|mimes:jpeg,jpg,png|max:9999',
            'nama'         => 'required|min:5',
            'deskripsi'   => 'required|min:10',
            'harga'         => 'required|numeric',
            'kategori'         => 'required|min:1',
            'stok'         => 'required|numeric'
        ]);

        //get product by ID
        $product = Product::findOrFail($id);

        //check if image is uploaded
        if ($request->hasFile('gambar')) {

            //delete old image
            Storage::delete('products/' . $product->gambar);

            //upload new image
            $image = $request->file('gambar');
            $image->storeAs('products', $image->hashName());

            //update product with new image
            $product->update([
                'gambar'         => $image->hashName(),
                'nama'         => $request->nama,
                'deskripsi'   => $request->deskripsi,
                'harga'         => $request->harga,
                'kategori'         => $request->kategori,
                'stok'         => $request->stok
            ]);
        } else {

            //update product without image
            $product->update([
                'nama'         => $request->nama,
                'deskripsi'   => $request->deskripsi,
                'harga'         => $request->harga,
                'kategori'         => $request->kategori,
                'stok'         => $request->stok
            ]);
        }

        //redirect to index
        return redirect()->route('products.index')->with(['success' => 'Data Berhasil Diubah!']);
    }
    /**
     * destroy
     *
     * @param  mixed $id
     * @return RedirectResponse
     */
    public function destroy($id): RedirectResponse
    {
        //get product by ID
        $product = Product::findOrFail($id);

        //delete image
        Storage::delete('products/' . $product->image);

        //delete product
        $product->delete();

        //redirect to index
        return redirect()->route('products.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}
