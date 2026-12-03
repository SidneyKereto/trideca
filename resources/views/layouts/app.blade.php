<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-black">
        <div class="min-h-screen bg-gray-100 text-black">
            @include('layouts.navigation')

            <!-- Global Broadcast System Announcement Banner -->
            @php
                $activeAnnouncement = \App\Models\SystemAnnouncement::where('is_active', true)->latest()->first();
                $bannerClasses = match ($activeAnnouncement?->type) {
                    'danger' => 'bg-red-700 border-red-800 text-white',
                    'warning' => 'bg-yellow-400 border-yellow-500 text-black',
                    default => 'bg-blue-800 border-blue-900 text-white',
                };
            @endphp

            @if($activeAnnouncement)
                <div class="w-full text-xs font-bold py-2.5 px-4 shadow-sm border-b transition flex items-center justify-between {{ $bannerClasses }}">
                    <div class="max-w-7xl mx-auto flex items-center space-x-2">
                        <span>📢</span>
                        <span>{{ $activeAnnouncement->message }}</span>
                    </div>

                    @auth
                        @if(optional(auth()->user()->role)->name === 'Super Admin')
                            <form action="{{ route('admin.announcements.dismiss', $activeAnnouncement) }}" method="POST" class="inline shrink-0">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-[10px] bg-black/25 hover:bg-black/45 text-white px-2 py-0.5 rounded border border-white/30 uppercase tracking-wider">
                                    Dismiss Notice
                                </button>
                            </form>
                        @endif
                    @endauth
                </div>
            @endif

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 text-black">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main class="text-black">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>