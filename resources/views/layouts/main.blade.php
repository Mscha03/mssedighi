<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'fa' ? 'rtl' : 'ltr' }}">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if(app()->getLocale() == 'fa')
        <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">
        <style>
            body { font-family: 'Vazirmatn', sans-serif; }
        </style>
    @endif
</head>
    <body class="bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 min-h-screen text-white">

        <!-- Language Switcher -->
        <div class="fixed top-6 {{ app()->getLocale() == 'fa' ? 'left-6' : 'right-6' }} z-50">
            <div class="flex gap-2 bg-white/10 backdrop-blur-lg rounded-full p-1 border border-white/20">
                <a href="{{ route('lang.switch', 'en') }}"
                   class="px-4 py-2 rounded-full transition-all {{ app()->getLocale() == 'en' ? 'bg-white text-purple-900 font-semibold' : 'text-white/70 hover:text-white' }}">
                    EN
                </a>
                <a href="{{ route('lang.switch', 'fa') }}"
                   class="px-4 py-2 rounded-full transition-all {{ app()->getLocale() == 'fa' ? 'bg-white text-purple-900 font-semibold' : 'text-white/70 hover:text-white' }}">
                    FA
                </a>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="fixed top-6 left-1/2 -translate-x-1/2 z-40">
            <div class="flex gap-4 bg-white/10 backdrop-blur-lg rounded-full px-6 py-3 border border-white/20">
                <a href="#"
                   class="transition-all hover:text-purple-300 {{ request()->routeIs('home') ? 'text-purple-300 font-semibold' : '' }}">
                    {{ app()->getLocale() == 'fa' ? 'خانه' : 'Home' }}
                </a>
                <a href="{{ route('projects') }}"
                   class="transition-all hover:text-purple-300 {{ request()->routeIs('projects') ? 'text-purple-300 font-semibold' : '' }}">
                    {{ __('Projects') }}
                </a>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="pt-32 pb-16 px-4">
            {{ $slot }}
        </main>

        <!-- Animated Background -->
        <div class="fixed inset-0 -z-10 overflow-hidden">
            <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-purple-500/30 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-blue-500/30 rounded-full blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
        </div>

    </body>
</html>
