<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

use App\Models\Carousel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarouselController extends Controller
{
    public function index() {
        $carousels = Carousel::all();
        return view('carousel.index', compact('carousels'));
    }

    public function create() {
        return view('carousel.create');
    }

    public function store(Request $request) {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $path = $request->file('image')->store('carousel_images', 'public');

        Carousel::create(['image' => $path]);

        return redirect()->route('carousel.index')->with('success', 'Gambar berhasil ditambahkan!');
    }

    public function edit(Carousel $carousel) {
        return view('carousel.edit', compact('carousel'));
    }

    public function update(Request $request, Carousel $carousel) {
        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($carousel->image);
            $carousel->image = $request->file('image')->store('carousel_images', 'public');
        }

        $carousel->save();

        return redirect()->route('carousel.index')->with('success', 'Gambar berhasil diupdate!');
    }

    public function destroy(Carousel $carousel)
{
    // cek dulu apakah ada gambar
    if ($carousel->gambar) {
        Storage::disk('public')->delete($carousel->gambar);
    }

    $carousel->delete();
 
    return redirect()->route('carousel.index')->with('success', 'Gambar berhasil dihapus!');
}
}