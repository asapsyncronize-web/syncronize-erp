@extends('layouts.app')

@section('title', 'Produtos')

@section('content')

<div class="flex justify-between mb-4">

    <input class="border p-2 rounded w-1/3" placeholder="Buscar produto...">

    <button class="bg-blue-600 text-white px-4 py-2 rounded">
        + Novo Produto
    </button>

</div>

<div class="bg-white rounded shadow overflow-hidden">

    <table class="w-full text-sm">

        <thead class="bg-gray-100">
        <tr>
            <th class="p-2 text-left">SKU</th>
            <th class="p-2 text-left">Nome</th>
            <th class="p-2 text-left">Tipo</th>
            <th class="p-2 text-left">Preço</th>
            <th class="p-2 text-left">Estoque</th>
        </tr>
        </thead>

        <tbody>

        <tr class="border-t">
            <td class="p-2">MOU-001</td>
            <td class="p-2">Mouse Gamer</td>
            <td class="p-2">Simples</td>
            <td class="p-2">R$ 120</td>
            <td class="p-2">15</td>
        </tr>

        <tr class="border-t">
            <td class="p-2">TEC-002</td>
            <td class="p-2">Teclado Mecânico</td>
            <td class="p-2">Variante</td>
            <td class="p-2">R$ 250</td>
            <td class="p-2">8</td>
        </tr>

        </tbody>

    </table>

</div>

@endsection