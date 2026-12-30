<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="theme-color" content="#0f172a" />

    <title>Bem-vindo ao ERP4U</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
    <div class="relative isolate flex min-h-screen flex-col overflow-hidden bg-gradient-to-br from-slate-950 via-slate-900 to-cyan-950">
        <div class="pointer-events-none absolute -left-32 top-24 h-96 w-96 rounded-full bg-cyan-400/10 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 bottom-0 h-96 w-96 rounded-full bg-blue-500/10 blur-3xl"></div>

        <header class="relative mx-auto flex w-full max-w-7xl justify-end px-6 py-6 sm:px-10">
            <nav aria-label="Navegação principal" class="flex flex-wrap items-center justify-end gap-2 text-sm sm:gap-5">
                @auth
                    <a
                        href="{{ route('dashboard') }}"
                        class="rounded-full px-3 py-2 font-medium text-slate-300 transition hover:text-white"
                    >
                        Dashboard
                    </a>
                @endauth
                @guest
                    @if (Route::has('login'))
                        <a
                            href="{{ route('login') }}"
                            class="rounded-full px-3 py-2 font-medium text-slate-300 transition hover:text-white"
                        >
                            Login
                        </a>
                    @endif
                    @if (Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="rounded-full bg-white px-4 py-2 font-semibold text-slate-900 shadow-lg shadow-black/10 transition hover:bg-cyan-50 sm:px-5"
                        >
                            Register
                        </a>
                    @endif
                @endguest
            </nav>
        </header>

        <main class="relative mx-auto flex w-full max-w-4xl flex-1 flex-col items-center justify-center gap-7 px-6 py-10 text-center sm:px-10">
            <img
                src="{{ asset('backend/assets/images/logo-light.png') }}"
                alt="ERP4U — The Students ERP World"
                width="1536"
                height="1024"
                class="block w-full max-w-xs rounded-2xl shadow-2xl shadow-black/30 sm:max-w-sm lg:max-w-md"
            />

            <section class="flex flex-col items-center">
                <p class="inline-flex items-center gap-2 rounded-full border border-cyan-300/20 bg-cyan-300/10 px-4 py-2 text-sm font-medium text-cyan-100">
                    <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                    Gestão simples para o seu dia a dia
                </p>

                <h1 class="mt-6 text-4xl font-bold tracking-tight text-white sm:text-5xl">
                    Bem-vindo ao <span class="text-cyan-300">ERP4U</span>
                </h1>
                <p class="mt-5 max-w-2xl text-lg leading-8 text-slate-300">
                    Acompanhe produtos, fornecedores e pedidos em um só lugar, com mais clareza para cuidar da sua operação.
                </p>

                <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                    @auth
                        <a
                            href="{{ route('dashboard') }}"
                            class="inline-flex items-center justify-center rounded-xl bg-cyan-400 px-6 py-3.5 font-semibold text-slate-950 shadow-lg shadow-cyan-950/30 transition hover:bg-cyan-300"
                        >
                            Acessar dashboard
                            <span aria-hidden="true" class="ml-2">&rarr;</span>
                        </a>
                    @else
                        @if (Route::has('login'))
                            <a
                                href="{{ route('login') }}"
                                class="inline-flex items-center justify-center rounded-xl bg-cyan-400 px-6 py-3.5 font-semibold text-slate-950 shadow-lg shadow-cyan-950/30 transition hover:bg-cyan-300"
                            >
                                Fazer login
                            </a>
                        @endif
                    @endauth
                    @guest
                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="inline-flex items-center justify-center rounded-xl border border-white/15 px-6 py-3.5 font-semibold text-white transition hover:border-white/30 hover:bg-white/5"
                            >
                                Criar uma conta
                            </a>
                        @endif
                    @endguest
                </div>

                <div class="mt-10 flex flex-wrap justify-center gap-x-8 gap-y-3 text-sm text-slate-300">
                    <span class="inline-flex items-center gap-2">
                        <span aria-hidden="true" class="text-cyan-300">&check;</span>
                        Produtos organizados
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span aria-hidden="true" class="text-cyan-300">&check;</span>
                        Fornecedores em dia
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span aria-hidden="true" class="text-cyan-300">&check;</span>
                        Pedidos acompanhados
                    </span>
                </div>
            </section>
        </main>

        <footer class="relative mx-auto flex w-full max-w-7xl justify-center px-6 pb-6 text-center text-sm text-slate-400">
            <span>&copy; {{ date('Y') }} ERP4U · Gestão que acompanha o seu ritmo.</span>
        </footer>
    </div>
</body>
</html>
