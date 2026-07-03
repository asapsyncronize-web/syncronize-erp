<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Syncronize ERP</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex h-screen">

    {{-- SIDEBAR --}}
    <aside class="w-64 bg-slate-900 text-white p-4">

        <h1 class="text-2xl font-bold mb-6">Syncronize</h1>

        <nav class="space-y-2 text-sm">

            <a href="{{ route('dashboard') }}" class="block p-2 rounded hover:bg-slate-700">
                Dashboard
            </a>

            <a href="{{ route('products') }}" class="block p-2 rounded hover:bg-slate-700">
                Produtos
            </a>

            <a href="{{ route('listings') }}" class="block p-2 rounded hover:bg-slate-700">
                Anúncios ML
            </a>

            <a href="{{ route('orders') }}" class="block p-2 rounded hover:bg-slate-700">
                Pedidos
            </a>

            <a href="{{ route('stock') }}" class="block p-2 rounded hover:bg-slate-700">
                Estoque
            </a>

            <a href="{{ route('financial') }}" class="block p-2 rounded hover:bg-slate-700">
                Financeiro
            </a>

        </nav>

    </aside>

    {{-- CONTEÚDO --}}
    <main class="flex-1 p-6 overflow-auto">

        {{-- TOP BAR --}}
        <div class="flex justify-between mb-6">

            <h2 class="text-xl font-semibold">
                @yield('title')
            </h2>

            <div class="text-sm text-gray-600">
                Mercado Livre • Pedro
            </div>

        </div>

        @yield('content')

    </main>

</div>

</body>
</html>