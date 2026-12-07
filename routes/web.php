<?php

use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::controller(PortalController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/profil', 'profil')->name('profil');
    Route::get('/akademik', 'akademik')->name('akademik');
    Route::get('/sdm', 'sdm')->name('sdm');
    Route::get('/riset-pengabdian', 'riset')->name('riset');
    Route::get('/kemahasiswaan', 'kemahasiswaan')->name('kemahasiswaan');
    Route::get('/layanan-unduhan', 'layanan')->name('layanan');
    Route::get('/kontak-pmb', 'kontak')->name('kontak');
    Route::get('/artikel/{slug}', 'showPost')->name('post.show');
});