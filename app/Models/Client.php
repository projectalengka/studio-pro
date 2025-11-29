<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
   protected $guarded = [];
   public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'phone', 'email']; // Bisa cari berdasarkan Nama, WA, Email
    }
}
