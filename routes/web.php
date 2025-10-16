<?php

use App\Livewire\AntrianLobi;
use App\Livewire\AntrianBpjs;
use App\Livewire\Display;
use App\Livewire\Pemanggilan;
use App\Livewire\Beranda;
use Illuminate\Support\Facades\Route;

Route::get('/', Beranda::class)->name('beranda');
Route::get('/beranda', Beranda::class)->name('beranda');
Route::get('/antrian-lobi',AntrianLobi::class)->name('antrian-lobi');
Route::get('/antrian-bpjs',AntrianBpjs::class)->name('antrian-bpjs');
Route::get('/display',Display::class)->name('display');
Route::get('/display/{plasmaFilter}', function ($plasmaFilter) {
    return view('livewire.display', ['plasmaFilter' => $plasmaFilter]);
})->name('display.plasma');
Route::get('/pemanggilan',Pemanggilan::class)->name('pemanggilan');
