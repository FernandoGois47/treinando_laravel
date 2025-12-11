@extends('layout')

@section('content')
<h1>Seja bem vindo

@if($userType == 'admin')
    <span style="color: red">Admin</span>
@elseif($userType == 'editor')
    <span style="color: blue">Editor</span>
@else
    <span style="color: green">user</span>
@endif
</h1>
<h1>Numero sem formatar: 1000</h1>
<h2>Numero formatado: @moeda(151213)</h2>


@endsection