<?php

namespace App\Models;

// --- BARIS INI YANG TADI KURANG ---
use Illuminate\Database\Eloquent\Factories\HasFactory; 
// ---------------------------------

use Illuminate\Database\Eloquent\Model;

class DesignCategory extends Model
{
    use HasFactory;
    
    protected $guarded = []; // Izinkan simpan data
}