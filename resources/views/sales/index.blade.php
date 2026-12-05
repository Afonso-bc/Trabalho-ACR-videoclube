@extends('layouts.videoclube_info')

@section('content')
<h1>Carrinho</h1>

<div id="vendaBox">

    @foreach ($vendas as $venda)
    <div class="uservenda">

    <div class="uservendadata"
        <h3> {{ $venda->data }} </h3>
</div>
    <div class="uservendafilmeNome"
        <h3>{{ $venda->filme->Nome }}</h3>
</div>
<div class="uservendafilmeImg">
    <img src="{{ $venda->filme->img }}">
</div>
<div class="userVendafilmePreco">
    <h3>€ {{ $venda->filme->Preco }}</h3>
</div>
</div>
@endforeach
</div>
@endsection
