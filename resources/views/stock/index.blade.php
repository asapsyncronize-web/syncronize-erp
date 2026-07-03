@extends('layouts.app')

@section('title', 'Estoque')

@section('content')

<div class="bg-white rounded shadow overflow-hidden">

    <table class="w-full text-sm">

        <thead class="bg-gray-100">
        <tr>
            <th class="p-2">Produto</th>
            <th class="p-2">Saldo</th>
            <th class="p-2">Movimento</th>
        </tr>
        </thead>

        <tbody>

        <tr class="border-t">
            <td class="p-2">Mouse Gamer</td>
            <td class="p-2">15</td>
            <td class="p-2">Entrada</td>
        </tr>

        </tbody>

    </table>

</div>

@endsection