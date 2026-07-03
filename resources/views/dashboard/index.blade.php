@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="grid grid-cols-4 gap-4">

    <div class="bg-white p-4 rounded shadow">
        <p class="text-gray-500">Faturamento</p>
        <h2 class="text-xl font-bold">R$ 4.350</h2>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <p class="text-gray-500">Pedidos</p>
        <h2 class="text-xl font-bold">28</h2>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <p class="text-gray-500">Vendidos</p>
        <h2 class="text-xl font-bold">41</h2>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <p class="text-gray-500">Ticket Médio</p>
        <h2 class="text-xl font-bold">R$ 155</h2>
    </div>

</div>

<div class="grid grid-cols-2 gap-4 mt-6">

    <div class="bg-white p-4 rounded shadow">
        <h3 class="font-bold mb-2">Últimos Pedidos</h3>
        <p>#1001 - R$ 250 - Enviado</p>
        <p>#1002 - R$ 180 - Preparando</p>
        <p>#1003 - R$ 90 - Entregue</p>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <h3 class="font-bold mb-2">Mais Vendidos</h3>
        <p>Mouse Gamer - 53</p>
        <p>Teclado - 42</p>
        <p>Notebook - 21</p>
    </div>

</div>

@endsection