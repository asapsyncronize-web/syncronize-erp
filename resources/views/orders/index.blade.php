@extends('layouts.app')

@section('title', 'Pedidos')

@section('content')

<div class="bg-white rounded shadow overflow-hidden">

    <table class="w-full text-sm">

        <thead class="bg-gray-100">
        <tr>
            <th class="p-2">Pedido</th>
            <th class="p-2">Cliente</th>
            <th class="p-2">Valor</th>
            <th class="p-2">Status</th>
        </tr>
        </thead>

        <tbody>

        <tr class="border-t">
            <td class="p-2">#1001</td>
            <td class="p-2">João</td>
            <td class="p-2">R$ 250</td>
            <td class="p-2 text-green-600">Enviado</td>
        </tr>

        </tbody>

    </table>

</div>

@endsection