@extends('layout')

@section('titulo','Serviço')

@section('content')
<h1>Serviço</h1>
<ul>
    @foreach($servico as $servico)
        <li>{{$servico['name']}} - {{$servico['description']}}</li>
    @endforeach
</ul>
@endsection