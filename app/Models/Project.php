<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    
    // IZINKAN SEMUA DATA DISIMPAN
    protected $guarded = [];
    // --- TAMBAHKAN INI UNTUK GLOBAL SEARCH ---
    public static function getGloballySearchableAttributes(): array
    {
        return ['title', 'client_name']; // Bisa cari berdasarkan Judul & Nama Klien
    } 
    
}
