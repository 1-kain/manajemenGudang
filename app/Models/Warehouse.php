<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'address',
    ];

    // Relasi balik: Gudang ini milik siapa?
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Satu gudang punya banyak produk
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Relasi: Satu gudang punya banyak riwayat
    public function histories()
    {
        return $this->hasMany(History::class);
    }
}
