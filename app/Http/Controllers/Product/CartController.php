<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
   public function add(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return redirect('/')->with('error', 'Produk tidak ditemukan');
        }

        $cart = \App\Models\Cart::where('user_id', auth()->id())
            ->where('product_id', $id)
            ->first();

        if ($cart) {
            $cart->jumlah += 1;
            $cart->save();
        } else {
            \App\Models\Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $id,
                'jumlah' => 1
            ]);
        }

        if ($request->redirect == 'cart') {
            return redirect('/cart');
        }

        return redirect('/')->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function index()
    {
        $products = \App\Models\Cart::with('product.discount')
            ->where('user_id', auth()->id())
            ->get();

        return view('cart', compact('products'));
    }


    public function pay(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect('/cart')->with('error', 'Keranjang kosong');
        }

        $total = 0;

        foreach ($cart as $item) {
            $total += $item['harga'];
        }

        // simpan ke session invoice
        session()->put('invoice', [
            'nama' => $request->nama,
            'method' => $request->method,
            'cart' => $cart,
            'total' => $total
        ]);

        // hapus cart
        session()->forget('cart');

        // ✅ redirect ke invoice
        return redirect('/invoice')->with('success', 'Pembayaran berhasil');
    }

    public function remove($id)
    {
        $cart = \App\Models\Cart::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if ($cart) {
            $cart->delete();
        }

        return redirect('/cart');
    }

    public function plus($id)
    {
        $cart = \App\Models\Cart::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if ($cart) {
            $cart->jumlah += 1;
            $cart->save();
        }

        return redirect('/cart');
    }

    public function minus($id)
    {
        $cart = \App\Models\Cart::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if ($cart) {
            if ($cart->jumlah > 1) {
                $cart->jumlah -= 1;
                $cart->save();
            } else {
                $cart->delete();
            }
        }

        return redirect('/cart');
    }

    public function update(Request $request, $id)
    {
        $cart = \App\Models\Cart::where('id', $id)
            ->where('user_id', auth()->id())
            ->first();

        if ($cart) {
            $jumlah = (int) $request->jumlah;

            if ($jumlah <= 0) {
                $cart->delete();
            } else {
                $cart->jumlah = $jumlah;
                $cart->save();
            }
        }

        return redirect('/cart');
    }
}