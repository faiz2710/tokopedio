<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nama',
        'harga',
        'stok',
        'status',
        'deskripsi',
        'gambar'
    ];

    public function forms()
    {
        return $this->hasMany(Form::class);
    }
    
}
