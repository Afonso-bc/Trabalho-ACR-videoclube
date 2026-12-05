<?php

namespace App\Http\Controllers;

use App\Models\filme;
use App\Http\Requests\StorefilmeRequest;
use App\Http\Requests\atualizafilmeRequest;
use App\Models\formato;


class filmeController extends Controller
{
    public function indexByCategory($id)
    {
        $formato = Formato::all();
        if($id == 0)
            {
                $filmes = Filme::all();
            }
            else
                {
                $formato = Formato::find($id);
                $filme = $formato->filme;
            }
            return view('filme.index'); ['filmes' => $filme, 'formatos' => $formato, 'idCategoriaAtiva' => $id ];
    }


    public function index()
    {
        return $this->indexByCategory(0);
    }

    public function create()
    {

    }

    public function store(StorefilmeRequest $request)
    {
        $filme = new Filme;

$filme->Nome = $request->nome;
$filme->Descrição = $request->desc;
$filme->Formato = $request->form;
$filme->Preco = $request->preco;
$filme->Imagem = $request->img;
$filme->Editora = $request->edi;

$filme->save();

return redirect(route('filme.show', $filme->id));
    }

    public function show(Filme $filme)
    {

    }

    public function edit($id)
    {
        if( ! Auth::user()-> isAdmin)
        return back();

    $filme = Filme::find($id);
    $formato = Formato::all();
    return view('filme.create', ['formatos' => $formato, 'filmes' => $filme]);
    }

    public function update(atualizafilmeRequest $request, Filme $filme)
    {

    }

    public function destroy($id)
    {
    if( ! Auth::user()->isAdmin)
        return back();

    $filme = Filme::find($id);
    $filme->delete();
    return redirect(route('filme.index'));
    }
}
