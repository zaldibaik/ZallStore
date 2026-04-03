<?php

// app/Models/Category.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    use HasFactory;

    protected $fillable = [
        'nama',
        'slug',
    ];

    // Relasi ke Product
    public function products()
    {
        return $this->hasMany(Product::class);
    }
} //