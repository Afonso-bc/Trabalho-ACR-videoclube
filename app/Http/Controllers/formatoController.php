<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\formato;
use App\Http\Requests\videoclubeformatoRequest;
use App\Http\Requests\atualizaformatoRequest;

class formatoController extends Controller
{
    public function index()
    {
        if (! Auth::user()?->isAdmin) {
            return back();
        }

        $formatos = formato::all();

        return view('formatos.index', ['Formatos' => $formatos]);
    }

    public function create()
    {
        return view('formatos.create');
    }

    public function store(videoclubeformatoRequest $request)
    {
        $formatos = new formato();
        $formatos->Nome = $request->nome;
        $formatos->save();

        return redirect(route('formatos.index'));
    }

    public function destroy(int $id)
    {
        if (! Auth::user()?->isAdmin) {
            return back();
        }

        $formatos = formato::findOrFail($id);
        $formatos->delete();

        return redirect(route('formatos.index'));
    }

    public function edit($id)
    {
        $formatos = formato::findOrFail($id);

        return view('formatos.create', ['Formatos' => $formatos]);
    }

    public function update(atualizaformatoRequest $request, $id)
    {
        $formatos = formato::findOrFail($id);
        $formatos->Nome = $request->nome;
        $formatos->save();

        return redirect(route('formatos.index'));
    }
}
