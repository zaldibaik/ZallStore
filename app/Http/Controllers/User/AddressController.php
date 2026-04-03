<?php

namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = auth()->user()->addresses;
        return view('profile.address', compact('addresses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_penerima' => 'required',
            'phone' => 'required|unique:addresses,phone',
            'alamat' => 'required',
        ]);

        Address::create([
            'user_id' => auth()->id(),
            'nama_penerima' => $request->nama_penerima,
            'phone' => $request->phone, 
            'alamat' => $request->alamat,
        ]);

        return back()->with('success', 'Alamat berhasil ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_penerima' => 'required',
            'phone' => 'required|unique:addresses,phone',
            'alamat' => 'required',
        ]);

        $address = Address::findOrFail($id);

        $address->update([
            'nama_penerima' => $request->nama_penerima,
            'phone' => $request->phone,
            'alamat' => $request->alamat,
        ]);

        return back()->with('success', 'Alamat berhasil diupdate');
    }

    public function destroy($id)
    {
        Address::destroy($id);

        return back()->with('success', 'Alamat berhasil dihapus');
    }
}