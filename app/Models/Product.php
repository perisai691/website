<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_unit_id', 
        'name', 
        'slug', 
        'description', 
        'price', 
        'image', 
        'shopee_url', 
        'is_featured'
    ];

    // Relasi: Produk ini milik unit apa?
    public function business_unit()
    {
        return $this->belongsTo(BusinessUnit::class);
    }
}