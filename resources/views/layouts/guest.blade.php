<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=playfair-display:400,700|outfit:300,400,600&display=swap" rel="stylesheet" />

    <style>
        .font-serif {
            font-family: 'Playfair Display', serif;
        }

        .font-sans {
            font-family: 'Outfit', sans-serif;
        }
    </style>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-[#3E350E] antialiased">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-[#EAE9E7]">
        <div class="mb-8 text-center">
            <a href="/">
                <img src="{{ asset('assets/media/logo.png') }}" alt="Logo" class="w-24 h-24 rounded-full object-cover shadow-2xl shadow-brand-gold/20 mx-auto mb-4 border-2 border-[#DAAD29]/20">
            </a>
            <h1 class="font-serif text-2xl uppercase tracking-tighter">Agostina Selva Studio</h1>
            <p class="text-[10px] uppercase tracking-[0.4em] text-[#DAAD29] font-bold mt-1">LMS & Beauty Studio</p>
        </div>

        <div class="w-full sm:max-w-md px-10 py-12 bg-white/40 backdrop-blur-xl border border-white/40 shadow-[0_32px_64px_-16px_rgba(62,53,14,0.1)] overflow-hidden sm:rounded-[3rem]">
            {{ $slot }}
        </div>
    </div>
</body>

</html>