<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Item Model
 * 
 * Merepresentasikan model Item di database
 * Atribut: id, name, price, created_at, updated_at
 */
class Item extends Model
{
    // Kolom yang bisa diisi (mass assignable)
    protected $fillable = ['name', 'price'];

    // Casting tipe data otomatis
    protected $casts = [
        'price' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
