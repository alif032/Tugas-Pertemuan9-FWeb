<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     *  INDEX — Tampilkan daftar produk dengan fitur Search & Pagination
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('product_name', 'like', '%' . $search . '%');
        }

        //  Sorting
        $sortBy = $request->get('sortBy', 'id');
        $sortOrder = $request->get('sortOrder', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $products = $query->paginate(2)->appends([
            'search' => $request->search,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
        ]);

        return view('master-data.product-master.index-product', compact('products'));
    }
    /**
     *  CREATE — Form tambah produk baru
     */
    public function create()
    {
        return view('master-data.product-master.create-product');
    }

    /**
     *  STORE — Simpan produk baru ke database
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'product_name' => 'required|string|max:255',
            'unit' => 'required|string',
            'type' => 'required|string',
            'information' => 'nullable|string',
            'qty' => 'required|integer|min:1',
            'producer' => 'required|string|max:255',
        ]);

        // Simpan produk baru
        Product::create([
            'product_name' => $request->product_name,
            'unit' => $request->unit,
            'type' => $request->type,
            'information' => $request->information,
            'qty' => $request->qty,
            'producer' => $request->producer,
        ]);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('product-index')->with('success', 'Product created successfully!');
    }

    /**
     *  SHOW — Tampilkan detail satu produk
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('master-data.product-master.detail-product', compact('product'));
    }

    /**
     *  EDIT — Form edit produk
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('master-data.product-master.edit-product', compact('product'));
    }

    /**
     *  UPDATE — Simpan perubahan data produk
     */
    public function update(Request $request, string $id)
    {
        // Validasi input
        $request->validate([
            'product_name' => 'required|string|max:255',
            'unit' => 'required|string',
            'type' => 'required|string',
            'information' => 'nullable|string',
            'qty' => 'required|integer|min:1',
            'producer' => 'required|string|max:255',
        ]);

        // Temukan produk & update
        $product = Product::findOrFail($id);
        $product->update([
            'product_name' => $request->product_name,
            'unit' => $request->unit,
            'type' => $request->type,
            'information' => $request->information,
            'qty' => $request->qty,
            'producer' => $request->producer,
        ]);

        // Redirect ke halaman index
        return redirect()->route('product-index')->with('success', 'Product updated successfully!');
    }

    /**
     *  DESTROY — Hapus produk
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('product-index')->with('success', 'Product deleted successfully!');
    }
}
