@extends('layouts.layout')

@section('content')
    <form class="container mt-5">
        <h1> Crie um Novo Contato </h1>
        <label class="form-label"> Nome </label>
        <input type="text" name="nome" class="form-control">
        <label class="form-label"> Telefone </label>
        <input type="text" name="telefone" class="form-control">
        <label class="form-label"> E-mail </label>
        <input type="email" name="email" class="form-control">
        <button class="btn btn-primary form-control mt-2"> Cadastrar </button>
    </form>
@endsection