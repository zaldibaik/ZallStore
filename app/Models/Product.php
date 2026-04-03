<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = ['nama','discount_id','harga','jumlah','gambar','category_id'];

    protected static function booted()
    {
        static::deleting(function ($product) {
            if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
                Storage::disk('public')->delete($product->gambar);
            }
        });

        static::updating(function ($product) {
            if ($product->isDirty('gambar')) {
                $oldImage = $product->getOriginal('gambar');

                if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
        });
    }

    public function getFinalPriceAttribute()
{
    if ($this->discount) {
        return $this->harga - ($this->harga * $this->discount->percentage / 100);
    }

    return $this->harga;
}
    // app/Models/Product.php
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function discount()
    {
        return $this->belongsTo(Discount::class);
    }
}