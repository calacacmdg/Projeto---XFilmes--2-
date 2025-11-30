<?php

use App\Models\Ator;
use App\Models\Filme;
use App\Models\Genero;
use App\Models\Produtora;
use App\Models\Diretor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/luan', function() {
    echo 'Olá Luan';
});

Route::get('/filmes/{filme}', function($filme) {
    echo 'Acessando dados do filme: '. $filme;
});

Route::view('/conheca', 'sobre');

Route::get('/generos', function() {
    $minhaVariavel = Genero::all();
    dd($minhaVariavel);
});

Route::get('/atores', function() {
    $minhaNovaVariavel = Ator::all();
    dd($minhaNovaVariavel);
});

Route::get('/', function() {
    $filmes = Filme::all();
    return view('lista-filmes', compact('filmes'));
})->name('lista-filmes');

Route::get('/detalhes-filme/{filme}', function(Filme $filme){
    return view('detalhes-filme', compact('filme'));
})->name('detalhes-filme');

Route::get('/produtoras', function() {
    $produtoras = Produtora::all();
    return view('produtoras-lista', compact('produtoras'));
})->name('lista-produtoras');

Route::get('/detalhes-produtora/{produtora}', function(Produtora $produtora){
    return view('detalhes-produtora', compact('produtora'));
})->name('detalhes-produtora');

Route::get('/diretores', function() {
    $diretores = Diretor::all();
    return view('diretores-lista', compact('diretores'));
})->name('lista-diretores');

Route::get('/detalhes-diretor/{diretor}', function(Diretor $diretor){
    return view('detalhes-diretor', compact('diretor'));
})->name('detalhes-diretor');

Route::get('/atores-lista', function() {
    $atores = Ator::all();
    return view('atores-lista', compact('atores'));
})->name('lista-atores');

Route::get('/detalhes-ator/{ator}', function(Ator $ator){
    return view('detalhes-ator', compact('ator'));
})->name('detalhes-ator');

Route::view('/login','login')->name('login');

Route::post('/logar', function (Request $request) {
    dd($request);
})->name('logar');