<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        return view('/invoice');
        
    }
    
    public function store(Request $request)
{
    if ($request->method == 'card') {
        $request->validate([
            'card_number' => 'required|min:16',
            'card_name' => 'required',
            'expired' => 'required',
            'cvv' => 'required|min:3'
        ]);
    }

    return redirect('/success')->with('success', 'Pembayaran berhasil!');
}
}