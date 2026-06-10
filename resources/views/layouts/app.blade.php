<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Livewire 4, Flux UI, and Blaze compiler demonstration">

    <title>{{ config('app.name', 'Simple Demo App') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
</head>
<body class="min-h-screen bg-zinc-50 text-zinc-950 antialiased dark:bg-zinc-950 dark:text-white">
    <div class="pointer-events-none fixed inset-x-0 top-0 -z-10 h-[34rem] bg-[radial-gradient(circle_at_top_left,rgba(124,58,237,0.16),transparent_35%),radial-gradient(circle_at_top_right,rgba(14,165,233,0.12),transparent_32%)]"></div>

    <header class="border-b border-zinc-200/80 bg-white/75 backdrop-blur-xl dark:border-white/10 dark:bg-zinc-950/75">
        <flux:container class="flex h-16 items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3 font-semibold" wire:navigate>
                <span class="grid size-9 place-items-center rounded-xl bg-violet-600 text-white shadow-lg shadow-violet-600/20">
                    <flux:icon.bolt class="size-5" />
                </span>
                {{ config('app.name') }}
            </a>

            <div class="flex items-center gap-2">
                <x-demo.tech-badge label="Livewire 4" />
                <x-demo.tech-badge label="Flux UI" />
                <x-demo.tech-badge label="Blaze" status="compiled" />
                <flux:button
                    onclick="const dark = !document.documentElement.classList.contains('dark'); document.documentElement.classList.toggle('dark', dark); window.localStorage.setItem('flux.appearance', dark ? 'dark' : 'light'); if (window.Flux && 'appearance' in window.Flux) window.Flux.appearance = dark ? 'dark' : 'light';"
                    variant="ghost"
                    square
                    aria-label="Toggle color theme"
                >
                    <flux:icon.moon class="size-5 dark:hidden" />
                    <flux:icon.sun class="hidden size-5 dark:block" />
                </flux:button>
            </div>
        </flux:container>
    </header>

    <main>
        @yield('content')
    </main>

    @fluxScripts
</body>
</html>
