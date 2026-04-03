<?php

namespace App\Http\Controllers\Product;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;


class OrderController extends Controller
{
    public function index()
    {
        
        $orders = Order::with('user', 'items')->get();
        return view('orders.index', compact('orders'));
    }
    public function destroy($id)
{
    $order = Order::findOrFail($id);

    // hapus item dulu (biar aman)
    $order->items()->delete();

    // hapus order
    $order->delete();

    return redirect('/orders')->with('success', 'Order berhasil dihapus');
}

public function updateStatus(Request $request, $id)
{
    $order = Order::findOrFail($id);

    $order->status = $request->status;
    $order->save();

    return back()->with('success', 'Status berhasil diubah');
}

public function myOrders()
{
    $orders = Order::with('items')
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('my-orders', compact('orders'));
}
}