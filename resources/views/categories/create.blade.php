@extends('layouts.videoclube.info')

@section('content')
@isset($formato)
<h1>Adicionar filme</h1>
@else
<h1>Editar Filme {{ $filme->Nome }}</h1>
@endisset

<div id="createProductBox">
    <form id="createProductform" method="POST" action="{{ route('filme.store') }}" enctype="multipart/form-data">
        @isset($filme)
        action="{{ route('filme.update',$filme->id) }}"
        @else
           action="{{ route('filme.store') }}"
        @endisset
        enctype="multipart/form-data">
        @csrf
        @isset($filme)
         @method('PUT')
        @endisset
        <h1>Nome do Filme</h1>
        <input id="nome" name="nome" type="text" placeholder="Nome do Filme" value="{{ old('nome')}}">
        value="{{ old('nome')==null && isset($filme)?$filme->Nome:old('nome'); }}">
        <h1>Descrição</h1>
        <input id="desc" name="desc" type="text" placeholder="Descrição" value="{{ old('desc')}}">
        value="{{ old('name')==null && isset($filme)?$filme->Descrição:old('desc'); }}">
        <h1>Formato</h1>
    <select id="form" name="form" value="{{ old('cat')}}">
        @foreach ($formatos as $formato)
        <option value="{{ $formatt->id }}"
        @if(  isset($filme) && old('cat') == null && $filme->filme_id == $filme->id
            || old('cat') -- $formato->id)
            selected
            @endif
            >{{ $formato->Name }}</option>
            @endforeach
    </select>
        <h1>Preço</h1>
        <input id="preco" name="preco" type="number" placeholder="Preço" value="{{ old('preco')}}">
        value="{{ old('name')==null && isset($filme)?$filme->Nome:Preço('preco'); }}">
        <h1>Imagem</h1>
        <div class="button" id=uploadimagebtn">
                 Escolha uma imagem
                </div>
               </div>
        <input type"hidden" id="img" name="img" type="file" required>
    </form>
    @isset($produto)
         <div id="editorImagemfilme">
            <img src="{{ $filme->img}}">
            <p>Adicione um ficheiro novo caso queira alterar a imagem que aparecerá no site.</p>
         </div>
         @endisset
    <div class="createProductButtons">
        <a href="{{ route('filme.index') }}">
            <div class="button">
                Atrás
            </div>
        </a>
        <a href="{{ route('login') }}">
            <div class="button" onclick="submitForm('createProductForm')">
                Criar
            </div>
    </div>
    @if(count($errors) >0 )
    @foreach ($errors ->all() as $error)
    <p>({$error})</p>
    @endforeach
    @endif
</div>
@endsection

@section('content')
@isset($formato)
<h1>Editar {{ $categoria->nome}}</h1>
@else
<h1>Adicionar formato</h1>
@endisset


<div id="createCategoryBox">
    <form id="createCategoryForm" method="POST" action="{{ route('formato.store'} }}">
        @isset($formato)
    action="{{ route('formato.update',$formato->id) }}"
        @else
           action="{{ route('formato.store') }}"
        @endisset>

    @csrf
        @isset($formato)
            @method('PUT')
            @endisset

            @section('content')

        <h1>Nome do formato</h1>
        <input id="nome" name="nome" type="text" placeholder="Formato novo" value="{{ old('nome') }}">
           value="{{ old('nome')==null && isset($formato)?$formato->Name:old('nome'); }}">
    </form>
<div class="createCategoryButtons">
    <a href="{{ route('dashboard') }}">
        <div class="button">
            Atrás
</div>
</a>
<div class="button" onclick="submitForm('createCategoryForm')">
    Criar
</div>
</div>
@if(count($errors) >0 )
 @foreach ($errors->all() as $error)
 <p>{{$error}}</p>
 @endforeach
 @endif
</div>
@endsection

<div id="createCategoryBox">
    <form id="createProductform" method="POST"
