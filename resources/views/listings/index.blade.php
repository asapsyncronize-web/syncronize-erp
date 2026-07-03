@extends('layouts.app')

@section('title', 'Anúncios Mercado Livre')

@section('content')

<div class="flex gap-2 mb-4">

    <a href="/ml/connect" class="bg-yellow-500 text-white px-4 py-2 rounded">
        Conectar ML
    </a>

    <a href="/ml/sync" class="bg-blue-600 text-white px-4 py-2 rounded">
        Sincronizar
    </a>

</div>

<div class="bg-white shadow rounded overflow-hidden">

<table class="w-full text-sm">

<thead class="bg-gray-100">
<tr>
    <th class="p-2">Título</th>
    <th class="p-2">Preço</th>
    <th class="p-2">Estoque</th>
    <th class="p-2">ID</th>
    <th class="p-2">Ações</th>
</tr>
</thead>

<tbody>

@isset($listings)
@foreach($listings as $item)

<tr class="border-t">

    <td class="p-2">{{ $item['title'] }}</td>
    <td class="p-2">R$ {{ $item['price'] }}</td>
    <td class="p-2">{{ $item['available_quantity'] }}</td>
    <td class="p-2">{{ $item['id'] }}</td>

    <td class="p-2">

        <form method="POST" action="/ml/duplicate/{{ $item['id'] }}">
            @csrf
            <button class="text-blue-600">Duplicar</button>
        </form>

    </td>

</tr>

@endforeach
@endisset

</tbody>

</table>

</div>

@endsection