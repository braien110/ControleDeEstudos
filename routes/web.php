<?php

use App\Http\Controllers\EstudoController;
use App\Http\Controllers\HistoricoController;
use App\Http\Controllers\TemaController;
use App\Models\Estudo;
use App\Models\Tema;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $totalEstudos = Estudo::count();
    $totalMinutos = Estudo::sum('duracao_minutos');
    $totalTemas = Tema::count();
    $ultimosEstudos = Estudo::with('tema')->latest('dia_estudo')->take(5)->get();

    return view('dashboard', compact('totalEstudos', 'totalMinutos', 'totalTemas', 'ultimosEstudos'));
})->name('dashboard');

Route::resource('temas', TemaController::class);
Route::resource('estudos', EstudoController::class);

Route::get('historico', [HistoricoController::class, 'index'])->name('historico');
