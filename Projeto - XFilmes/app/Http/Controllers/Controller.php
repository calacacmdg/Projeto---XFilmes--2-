<?php

namespace App\Http\Controllers;

use App\Models\Produtora;
use Illuminate\Http\Request;

class ProdutoraController extends Controller
{
    public function index()
    {
        $produtoras = Produtora::all();
        return view('produtoras-lista', compact('produtoras'));
    }

    public function show(Produtora $produtora)
    {
        return view('detalhes-produtora', compact('produtora'));
    }
}