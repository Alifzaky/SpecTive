<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laptop extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi melalui Laptop::create() dan $laptop->update().
    protected $fillable = [
        'title',
        'brand',
        'price',
        'thumbnail',
        'image',
        'description',
        'specs',
        'status',
    ];

    // Accessor untuk menampilkan harga dengan format dolar.
    public function getFormattedPriceAttribute(): string
    {
        return '$' . number_format((float) $this->price, 2, '.', ',');
    }
}
