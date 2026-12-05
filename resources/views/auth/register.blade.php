@extends('layouts.videoclube.info')

@section('content')
<h1>Registo</h1>
<div id="registerBox">
    <form id="registerform" method="POST" action="{{ route('register') }}">
        @csrf
        <h1>Nome</h1>
        <input id="name" name="name" type="text" placeholder="Nome">
        <h1>Email</h1>
        <input id="email" name="email" type="email" placeholder="Email">
        <h1>Palavra-passe</h1>
        <input id="passe" name="passe" type="password" placeholder="Passe">
        <h1>Confirmar palavra-passe</h1>
        <input id="passe_confirma" name="passe_confirma" type="password" placeholder="Confirmar passe">
    </form>
    <div class="registerButtons">
        <a href="{{ route('products.index') }}">
            <div class="button">
                Atrás
            </div>
        </a>
        <a href="{{ route('login') }}">
            <div class="button">
                Entrar
            </div>
        </a>
        <div class="button" onclick="submitForm('registerform')">
                Criar conta
            </div>
    </div>
    @if(count($errors) >0 )
    @foreach ($errors ->all() as $error)
    <p>({$error})</p>
    @endforeach
    @endif
</div>
@endsection
