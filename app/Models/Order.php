<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\User;

class Order extends Model
{
    protected $fillable = [
    'user_id',
    'nama_penerima',
    'no_hp',
    'alamat',
    'total',
    'ongkir',
    'status'
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}