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
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Global Broadcast System Announcement Banner -->
            @php
                $activeAnnouncement = \App\Models\SystemAnnouncement::where('is_active', true)->latest()->first();
            @endphp

            @if($activeAnnouncement)
                <div class="w-full text-white text-xs font-bold py-2.5 px-4 shadow-sm border-b transition flex items-center justify-between
                    {{ $activeAnnouncement->type === 'danger' ? 'bg-red-700 border-red-800' : ($activeAnnouncement->type === 'warning' ? 'bg-yellow-600 border-yellow-700 text-gray-900' : 'bg-blue-800 border-blue-900') }}">
                    
                    <div class="max-w-7xl mx-auto flex items-center space-x-2">
                        <span>📢</span>
                        <span>{{ $activeAnnouncement->message }}</span>
                    </div>

                    @auth
                        @if(auth()->user()->role->name === 'Super Admin')
                            <form action="{{ route('admin.announcements.dismiss', $activeAnnouncement) }}" method="POST" class="inline shrink-0">
                                @csrf 
                                @method('PATCH')
                                <button type="submit" class="text-[10px] bg-black/20 hover:bg-black/40 text-white px-2 py-0.5 rounded border border-white/30 uppercase tracking-wider">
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
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>