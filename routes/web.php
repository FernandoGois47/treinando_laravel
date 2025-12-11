<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;


Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/servico', [SiteController::class, 'servico'])->name('servico');
Route::get('/contato', [SiteController::class, 'contato'])->name('contato');

