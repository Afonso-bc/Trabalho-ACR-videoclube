<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Http\Requests\StorevendaRequest;
use App\Http\Requests\atualizavendaRequest;


class vendaController extends Controller
{
    public function index()
    {
         if( Auth::user()->isAdmin )
          return back();

           $user = Auth::user();
           $venda = $user->venda;

        return view('venda.index', ['vendas'=> $venda]);
    }

    public function store($p_id)
    {
        if( Auth::user()->isAdmin )
        return back();

        $cliente= Auth::user();

        $venda = new Sale();
        $venda->cliente_id = $cliente->id;
        $venda->filme_id = $p_id;
        $venda->data = now();
        $venda->save();

        return redirect(route('venda.index'));
    }

}

