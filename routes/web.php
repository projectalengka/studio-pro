<?php

use Illuminate\Support\Facades\Route;
use App\Models\Project;              // <-- Pindah ke atas
use Barryvdh\DomPDF\Facade\Pdf;      // <-- Pindah ke atas

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Route Bawaan Laravel (Halaman Welcome)
Route::get('/', function () {
    // Ambil hanya project yang dicentang "Published"
    $projects = \App\Models\Project::where('is_published', true)
                ->latest()
                ->get();

    return view('welcome', ['projects' => $projects]);
});

// Route Baru: Cetak Invoice
Route::get('/invoice/{record}', function (Project $record) {
    $pdf = Pdf::loadView('invoice', ['record' => $record]);
    return $pdf->stream();
})->name('invoice.print');