<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Nasabah;
use App\Models\TokoProfile;
use Filament\Facades\Filament;
use App\Http\Controllers\StrukMutasiRekeningController;

Route::redirect('/', '/admin');

/*
|--------------------------------------------------------------------------
| STRUK SETORAN
|--------------------------------------------------------------------------
| - Bisa untuk nasabah (tabung / tarik)
| - Bisa untuk donasi (tanpa nasabah)
| - Nasabah bersifat opsional
*/
Route::get('/struk/setoran/{nasabah?}', function (?Nasabah $nasabah, Request $request) {
    $toko = TokoProfile::first();

    return view('filament.pages.transaksi-setoran.components.struk-setoran', [
        'toko'    => $toko,
        'nasabah' => $nasabah, // bisa null (donasi)
        'petugas' => Filament::auth()->user()->name ?? '-',
        'jenis'   => $request->get('jenis'),
        'berat'   => $request->get('berat'),
        'nilai'   => $request->get('nilai'),
        'poin'    => $request->get('poin'),
        'waktu'   => now(),
    ]);
})->name('struk.setoran');

Route::get('/struk/mutasi-rekening/{transaksi}', [StrukMutasiRekeningController::class, 'show'])
    ->name('struk.mutasi-rekening');
