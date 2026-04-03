<?php

namespace App\Http\Controllers\Product;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Carousel;
use App\Models\Category;
use App\Models\Discount;

class ProductController extends Controller
{
    // 🔹 TAMPILKAN PRODUK UNTUK ADMIN
    public function index()
    {
        $products = Product::with('category')->get();
        $categories = Category::all();
        $carousels = Carousel::all();
        return view('product.index', compact('products', 'carousels', 'categories'));
    }

    // 🔹 HALAMAN SHOP UNTUK USER
     public function shop()
    {
        // Ambil semua produk yang stoknya > 0
        $products = Product::with('category','discount')->where('jumlah', '>', 0)->get();

        // Ambil semua kategori
        $categories = Category::all();

        $discounts = Discount::all();

        // Ambil carousel
        $carousels = Carousel::all();

        // Kirim ke view
        return view('/home', compact('products', 'categories', 'carousels'));
    }

    // 🔹 FORM CREATE PRODUK
    public function create()
    {
        $discounts = Discount::all();
        $categories = Category::all();
        return view('product.create', compact('categories','discounts'));
    }

    // 🔹 SIMPAN PRODUK + GAMBAR
    public function store(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'harga' => 'required|numeric|min:0',
        'discount_id' => 'required|numeric|min:0',
        'jumlah' => 'required|integer|min:0',
        'discount_id' => 'nullable|exists:discounts,id',
        'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'category_id' => 'required|exists:categories,id', 
    ]);

    $gambar = $request->file('gambar')->store('products', 'public');

    Product::create([
        'nama' => $request->nama,
        'harga' => $request->harga,
        'discount_id' => $request->discount_id ?: null,
        'jumlah' => $request->jumlah,
        'gambar' => $gambar,
        'category_id' => $request->category_id, // pastikan ini tersimpan
    ]);

    return redirect()->route('product.index')->with('success', 'Produk berhasil ditambahkan!');
}

    // 🔹 FORM EDIT PRODUK
    public function edit($id)
    {
        $discounts = Discount::all(); 
        $product = Product::findOrFail($id);
        $categories = Category::all(); // kirim kategori untuk dropdown
        return view('product.edit', compact('product', 'categories','discounts'));
    }

    // 🔹 UPDATE PRODUK
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'discount_id' => 'required|numeric',
            'jumlah' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product = Product::findOrFail($id);

        // jika ada gambar baru, upload
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar')->store('products', 'public');
            $product->gambar = $gambar;
        }

        $product->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'discount_id' => $request->discount_id ?? null,
            'jumlah' => $request->jumlah,
            'category_id' => $request->category_id,
        ]);

        return redirect('/product')->with('success', 'Produk berhasil diupdate ✅');
    }

    // 🔹 HAPUS PRODUK
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect('/product')->with('success', 'Produk berhasil dihapus ❌');
    }

    // 🔹 LIHAT DETAIL PRODUK
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('product.show', compact('product'));
    }

    // 🔹 TAMBAH PRODUK KE KERANJANG (from shop)
    public function addToCart(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($id);

        // cek stok
        if ($request->jumlah > $product->jumlah) {
            return back()->with('error', 'Jumlah melebihi stok tersedia');
        }

        $cart = \App\Models\Cart::where('user_id', auth()->id())
            ->where('product_id', $id)
            ->first();

        if ($cart) {
            $cart->jumlah += $request->jumlah;
            $cart->save();
        } else {
            \App\Models\Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $id,
                'jumlah' => $request->jumlah
            ]);
        }

        return redirect('/cart')->with('success', 'Produk berhasil ditambahkan ke keranjang');
    }
}