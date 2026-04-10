<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    // Tambahkan baris ini sesuai dengan kolom di migrasi kamu
    protected $fillable = [
        'title',
        'icon',
        'description',
        'image'
    ];
}