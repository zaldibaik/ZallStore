<?php

namespace App\Http\Controllers\Product;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
        public function invoice($id)
    {
        $order = Order::with('items', 'user')->findOrFail($id);

        return view('invoice', compact('order'));
    }

}