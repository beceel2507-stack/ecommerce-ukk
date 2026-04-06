<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts: Outfit for a modern, premium feel -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { font-family: 'Outfit', sans-serif; }
            .auth-bg {
                background-image: url('{{ asset('images/auth-bg.png') }}');
                background-size: cover;
                background-position: center;
            }
            .glass-effect {
                background: rgba(255, 255, 255, 0.8);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.3);
            }
        </style>
    </head>
    <body class="antialiased text-gray-900">
        <div class="min-h-screen flex flex-col sm:flex-row">
            <!-- Left Side: Image & Branding -->
            <div class="hidden lg:flex lg:w-1/2 auth-bg relative items-center justify-center p-12">
                <div class="absolute inset-0 bg-blue-900/20 backdrop-brightness-75"></div>
                <div class="relative z-10 text-center text-white max-w-lg">
                    <a href="/" class="inline-block mb-8 transition-transform hover:scale-105">
                        <x-application-logo class="w-24 h-24 fill-current text-white drop-shadow-lg" />
                    </a>
                    <h2 class="text-4xl font-bold mb-4 drop-shadow-md">Toko Online Terpercaya</h2>
                    <p class="text-xl text-blue-50 font-light drop-shadow-sm">Masuk untuk menjelajahi ribuan produk berkualitas dengan harga terbaik.</p>
                </div>
            </div>

            <!-- Right Side: Form -->
            <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-12 bg-gray-50">
                <div class="w-full max-w-md">
                    <!-- Mobile Logo -->
                    <div class="lg:hidden flex justify-center mb-8">
                        <a href="/">
                            <x-application-logo class="w-16 h-16 fill-current text-blue-600" />
                        </a>
                    </div>
                    
                    <div class="bg-white p-8 sm:p-10 rounded-2xl shadow-xl border border-gray-100">
                        {{ $slot }}
                    </div>
                    
                    <footer class="mt-8 text-center text-sm text-gray-500">
                        &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                    </footer>
                </div>
            </div>
        </div>
    </body>
</html>
