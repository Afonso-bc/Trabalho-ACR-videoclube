@extends('layouts.videoclube_info')

@section('content')
<h1>Formatos</h1>

    @foreach ($filmes as $filme)
    <div class="filmeBox">
        <div class="filmeImage">
            <img src="{{ $filme->img }}">
        </div>
        <div class="filmeName">
            <h2> {{ $filme->Nome }} </h2>
        </div>
        <div class="filmeCost">
            <h2> {{ $filme->preco }} </h2>
        </div>

        <div class="filmeButtons">
            <<a href="{{ route('products.show',$filme->id) }}">
            <div class="button">
                Informação
            </div>
</a>
<form id="buy_{{ $filme->id }}" action="{{ route('venda.store',$filme->id) }}"
method="POST">
@csrf
</form>
            <div class="button" onclick="submitForm('buy_{{ $filme->id }}')">
                Comprar
            </div></a>
        </div>
        @auth
        @if( Auth::user()->isAdmin)
        <div class="deleteButton" onclick="submitForm('destroy_{{ $filme->id }}')"
        <img src="/img/apagar.svg">
        <form id="destroy_{{ $filme->id }}" action="{{ route('filme.destroy',$filme->id) }}"
        method="POST">
        @crsf
        @method('DELETE')
</form>
</div>
<a href="{{ route('filme.edit', $filme->id) }}">
    <div class="editButton" title="Editar {{ $filme->Nome }}">
        <img src="/img/edicao.png">
</div>
</a>
@endif
@endauth
    </div>
    @endforeach
</div>
 @endsection

