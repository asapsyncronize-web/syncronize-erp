@extends('layouts.app')

@section('title', 'Financeiro')

@section('content')

<div class="grid grid-cols-3 gap-4">

    <div class="bg-white p-4 rounded shadow">
        <p>Receita</p>
        <h2 class="text-xl font-bold">R$ 12.500</h2>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <p>Custos</p>
        <h2 class="text-xl font-bold">R$ 6.200</h2>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <p>Lucro</p>
        <h2 class="text-xl font-bold">R$ 6.300</h2>
    </div>

</div>

@endsection