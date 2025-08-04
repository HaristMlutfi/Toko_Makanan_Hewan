<?php
// ==========================================
// Nama  : Harist Muhammad Lutfi
// NIM   : 10121191
// ==========================================
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller {

    public function index(Request $request) {
        $query = Product::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('nama_produk', 'like', "%$search%")
                ->orWhere('jenis_hewan', 'like', "%$search%");
        }

        $products = $query->paginate(4)->withQueryString(); // Pagination + query string

        return view('index', compact('products'));
    }


    public function adminIndex(Request $request)
    {
        $query = Product::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('nama_produk', 'like', '%' . $search . '%')
                ->orWhere('jenis_hewan', 'like', '%' . $search . '%');
        }

        $products = $query->paginate(5)->withQueryString();
        $totalProduk = Product::count();

        return view('admin.product', compact('products', 'totalProduk'));
    }

    public function create() {
        return view('admin.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nama_produk' => 'required',
            'jenis_hewan' => 'required',
            'berat' => 'required|numeric|min:0',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['nama_produk', 'jenis_hewan', 'berat', 'harga', 'stok']);

        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('uploads', 'public');
            $data['gambar'] = $gambarPath;
        }

        Product::create($data);

        return redirect('/admin');
    }


    public function edit($id) {
        $product = Product::findOrFail($id);
        return view('admin.edit', compact('product'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'nama_produk' => 'required',
            'jenis_hewan' => 'required',
            'berat' => 'required|numeric|min:0',
            'harga' => 'required|integer',
            'stok' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $product = Product::findOrFail($id);
        $data = $request->only(['nama_produk', 'jenis_hewan', 'berat', 'harga', 'stok']);

        if ($request->hasFile('gambar')) {
            if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
                Storage::disk('public')->delete($product->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('uploads', 'public');
        }

        $product->update($data);

        return redirect('/admin');
    }

    public function destroy($id) {
        $product = Product::findOrFail($id);

        if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        return redirect('/admin');
    }
}
