@extends('layouts.videoclube.info')

@section('content')
<h1>Painel de Controlo</h1>
<div id="dashboardBox">
    <a href="{{ route('filme.index') }}"><p>Ver produtos</p></a>
    @if(Auth::user()->isAdmin)
    <a href="{{ route('filme.create') }}"><p>Adicionar filmes</p></a>
    <a href="{{ route('formato.index') }}"><p>Ver formatos</p></a>
    <a href="{{ route('formato.create') }}"><p>Criar categoriaas</p></a>
@else
      <a href="{{ route('vendas.index') }}"><p>Carrinho</p></a>
      @endif
</div>
@endsection
