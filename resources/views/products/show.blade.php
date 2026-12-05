@extends('layouts.videoclube_info')

@section('content')
<h1>Informações adicionais</h1>

<div id="detailsBox">
    <div class="filmeDetailsImage">
            <img src="{{ $filme->img }}">
        </div>
        <div class="filmeDetailsNome">
            <h2> {{ $filme->Nome }} </h2>
        </div>
        <div class="filmeDetailspreco">
            <h2> {{ $filme->preco }} </h2>
        </div>
        <div class="filmeDetailsDescricao">
            <p> {{ $filme->Desc }} </p>
        </div>
        <div class="filmeDetailsformato">
            <p> {{ $filme->for_id }} </p>
        </div>

        <div class="filmeButtons">
            <<a href="{{ route('filme.index') }}">
            <div class="button">
                Atrás
            </div>
</a>

            <div class="button">
                Comprar
            </div>
        </div>
        @auth
        @if( Auth::user()->isAdmin)
        <div class="deleteButton2" onclick="submitForm('destroy_{{ $filme->id }}')"
        title="Eliminar {{ $filme->Nome }}">
        <img src="/img/apagar.svg">
        <form id="destroy_{{ $filme->id }}" action="{{ route('filme.destroy',$filme->id) }}"
           method="POST">
           @csrf
           @method('DELETE')
</form>
</div>
<a href="{{ route('products.edit', $filme->id) }}">
    <div class="editButton2" title="Editar {{ $filme->Name }}">
        <img src="/img/edicao.png">
</div>
</a>
@endif
@endauth
</div>
@endforeach
    </div>
 @endsection
