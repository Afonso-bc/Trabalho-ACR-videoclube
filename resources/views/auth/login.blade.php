@extends('layouts.videoclube_info')

@section('content')
<h1>Entrar</h1>
<div id="loginBox">
    <form id="loginForm" method="POST" action="{{ route('login') }}">
        @csrf
        <h1>Endereço de email</h1>
        <input id="email" name="email" type="email" placeholder="Enderço de Email">
        <h1>Palavra Passe</h1>
        <input id="passe" name="passe" type="passe" placeholder="Palavra-passe">
    </form>
    <div class="loginButtons"
    <a href="{{ route('filmes.index') }}">
        <div class="button">
            Voltar
        </div>
    </a>
    <a href="{{ route('registrar') }}">
        <div class="button">
            Registrar
        </div>
    </a>
    <div class="button" onclick="submitForm('loginForm')">
            Entrar
        </div>
</div>
@if(count($errors) >0 )
@foreach ($errors->all() as $error)
<p>{{$error}}</p>
@endforeach
@endif
</div>
@endsection
