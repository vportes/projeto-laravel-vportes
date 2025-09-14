<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Meu CRUD')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-b from-slate-50 to-slate-100 text-slate-800">
<header class="sticky top-0 z-50 border-b border-slate-200 bg-white/80 backdrop-blur">
    <nav class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-semibold text-slate-900 hover:text-blue-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3l8 6v12h-6v-6H10v6H4V9l8-6z"/></svg>
                    Meu CRUD
                </a>
                <div class="hidden md:flex items-center gap-6">
                    <a href="{{ route('produtos.index') }}" class="text-slate-600 hover:text-slate-900 transition-colors">Produtos</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-slate-600 hover:text-slate-900 transition-colors">Dashboard</a>
                    @endauth
                </div>
            </div>
            <div class="hidden md:flex items-center gap-4">
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm ring-1 ring-blue-500/50 hover:bg-blue-700 transition-colors">
                            Sair
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition-colors">
                        Entrar
                    </a>
                @endauth
            </div>
            <button x-data @click="$dispatch('toggle-mobile-menu')" class="md:hidden inline-flex items-center justify-center rounded-md p-2 text-slate-600 hover:bg-slate-100 hover:text-slate-900">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"/></svg>
            </button>
        </div>
    </nav>
    <div x-data="{ open:false }"
         x-on:toggle-mobile-menu.window="open = !open"
         x-show="open" x-cloak
         class="md:hidden border-t border-slate-200 bg-white">
        <div class="space-y-1 px-4 py-3">
            <a href="{{ route('produtos.index') }}" class="block rounded-md px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-100">Produtos</a>
            @auth
                <a href="{{ route('dashboard') }}" class="block rounded-md px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-100">Dashboard</a>
                <form action="{{ route('logout') }}" method="POST" class="px-3">
                    @csrf
                    <button type="submit" class="mt-1 w-full rounded-md bg-blue-600 px-3 py-2 text-base font-medium text-white hover:bg-blue-700">Sair</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block rounded-md px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-100">Entrar</a>
            @endauth
        </div>
    </div>
</header>

<main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
    @if(session('success'))
        <div class="mb-6 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-green-800">
            <div class="flex items-start gap-2">
                <span class="mt-0.5 inline-block h-2.5 w-2.5 rounded-full bg-green-500"></span>
                <p class="font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-red-800">
            <div class="flex items-start gap-2">
                <span class="mt-0.5 inline-block h-2.5 w-2.5 rounded-full bg-red-500"></span>
                <p class="font-medium">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <div class="rounded-xl border border-slate-200 bg-white/90 p-6 shadow-sm">
        @yield('content')
    </div>
</main>

<footer class="mt-12 border-t border-slate-200 bg-white/70">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-6 text-center text-sm text-slate-500">
        © {{ date('Y') }} Meu CRUD.
        <a href="https://github.com/laravel-flex/projeto-laravel-vportes" target="_blank" rel="noopener" class="text-blue-600 hover:text-blue-700 underline">GitHub</a>
    </div>
</footer>

</body>
</html>
