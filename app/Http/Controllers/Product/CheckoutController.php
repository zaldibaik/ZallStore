<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        $total = 0;

        foreach ($cart as $item) {
            $total += $item->product->final_price * $item->jumlah;

            // kurangi stok
            $product = Product::find($item->product->id);
            if ($product) {
                $product->jumlah -= $item->jumlah;
                if ($product->jumlah < 0) {
                    $product->jumlah = 0;
                }
                $product->save();
            }
        }

        return view('checkout', compact('cart', 'total'));
    }

    public function payment(Request $request)
    {
        $address = Address::findOrFail($request->address_id);

        $cart = Cart::with('product', 'discount')
            ->where('user_id', auth()->id())
            ->get();

        if ($cart->isEmpty()) {
            return redirect('/cart')->with('error', 'Keranjang kosong');
        }

        $total = 0;

        foreach ($cart as $item) {
            $total += $item->product->final_price * $item->jumlah;
            // kurangi stok
            $product = Product::find($item->product->id);
            if ($product) {
                $product->jumlah -= $item->jumlah;
                if ($product->jumlah < 0) {
                    $product->jumlah = 0;
                }
                $product->save();
            }
        }

        $ongkir = 10000;
        $grandTotal = $total + $ongkir;

        $order = Order::create([
            'user_id' => auth()->id(),
            'address_id' => $address->id,
            'nama_penerima' => $address->nama_penerima,
            'no_hp' => $address->phone,
            'alamat' => $address->alamat,
            'total' => $grandTotal,
            'ongkir' => $ongkir,
            'status' => 'paid',
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product->id,
                'nama_produk' => $item->product->nama,
                'harga' => $item->product->final_price,
                'harga_asli' => $item->product->harga,
                'jumlah' => $item->jumlah,
            ]);
        }

        Cart::where('user_id', auth()->id())->delete();

        return redirect('/processing/' . $order->id)
            ->with('success', 'Pembayaran berhasil');
    }

    public function exportPdf($id)
    {
        $order = Order::with('items', 'user')->findOrFail($id);

        $pdf = Pdf::loadView('invoice_pdf', compact('order'));

        return $pdf->download('invoice-' . $order->id . '.pdf');
    }
}