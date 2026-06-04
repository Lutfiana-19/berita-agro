<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    use HasFactory;

    // Kolom 'gambar' sudah ditambahkan di dalam array ini
    protected $fillable = ['title', 'slug', 'body', 'gambar'];
}