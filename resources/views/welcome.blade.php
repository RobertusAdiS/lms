<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Customizable LMS') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100 text-gray-900">
        <div class="min-h-screen flex flex-col">
            <header class="bg-white border-b border-gray-100">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                    <a href="/" class="flex items-center gap-2">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                        <span class="font-semibold text-lg text-gray-800">{{ config('app.name', 'Customizable LMS') }}</span>
                    </a>

                    <nav class="flex items-center gap-4">
                        @auth
                            <a href="{{ route('dashboard') }}"
                               class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                {{ __('Dashboard') }}
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                                {{ __('Log in') }}
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                   class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                    {{ __('Register') }}
                                </a>
                            @endif
                        @endauth
                    </nav>
                </div>
            </header>

            <main class="flex-1">
                <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
                    <div class="max-w-3xl">
                        <h1 class="text-4xl sm:text-5xl font-bold tracking-tight text-gray-900">
                            {{ __('A clean, customizable Learning Management System') }}
                        </h1>
                        <p class="mt-6 text-lg text-gray-600">
                            {{ __('Teachers create classes, share a join code, post materials and assignments, and grade student work. Students join with a code, submit their work, and see their scores and feedback.') }}
                        </p>

                        <div class="mt-8 flex flex-wrap gap-3">
                            @auth
                                <a href="{{ route('dashboard') }}"
                                   class="inline-flex items-center px-5 py-2.5 bg-gray-800 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-gray-700">
                                    {{ __('Go to dashboard') }}
                                </a>
                            @else
                                <a href="{{ route('register') }}"
                                   class="inline-flex items-center px-5 py-2.5 bg-gray-800 border border-transparent rounded-md font-semibold text-sm text-white hover:bg-gray-700">
                                    {{ __('Create an account') }}
                                </a>
                                <a href="{{ route('login') }}"
                                   class="inline-flex items-center px-5 py-2.5 bg-white border border-gray-300 rounded-md font-semibold text-sm text-gray-700 hover:bg-gray-50">
                                    {{ __('Log in') }}
                                </a>
                            @endauth
                        </div>
                    </div>

                    <div class="mt-16 grid gap-6 sm:grid-cols-3">
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <h2 class="font-semibold text-gray-900">{{ __('Classes and join codes') }}</h2>
                            <p class="mt-2 text-sm text-gray-600">
                                {{ __('Teachers manage their own classes and share a short join code; students enroll in seconds.') }}
                            </p>
                        </div>

                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <h2 class="font-semibold text-gray-900">{{ __('Materials and assignments') }}</h2>
                            <p class="mt-2 text-sm text-gray-600">
                                {{ __('Post notes, links, and file attachments, then set assignments with due dates and maximum scores.') }}
                            </p>
                        </div>

                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <h2 class="font-semibold text-gray-900">{{ __('Submissions and grading') }}</h2>
                            <p class="mt-2 text-sm text-gray-600">
                                {{ __('Students submit text or files until the deadline; teachers grade with a score and feedback.') }}
                            </p>
                        </div>
                    </div>
                </section>
            </main>

            <footer class="bg-white border-t border-gray-100">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-sm text-gray-500">
                    {{ config('app.name', 'Customizable LMS') }} — {{ __('built with Laravel, Blade, and Tailwind CSS.') }}
                </div>
            </footer>
        </div>
    </body>
</html>
