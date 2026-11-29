<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <!-- Search & Filter Form -->
                <form method="GET" action="{{ route('home') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <input type="text" name="county" value="{{ request('county') }}" placeholder="Filter by County" class="rounded-md border-gray-300 shadow-sm">
                    <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max Price (KES)" class="rounded-md border-gray-300 shadow-sm">
                    <input type="number" step="0.1" name="min_size" value="{{ request('min_size') }}" placeholder="Min Size (Acres)" class="rounded-md border-gray-300 shadow-sm">
                    <button type="submit" class="bg-blue-600 text-white rounded-md px-4 py-2 hover:bg-blue-700">Filter Listings</button>
                </form>

                @if($parcels->count())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($parcels as $p)
                            <a href="{{ route('parcels.show', $p) }}" class="block border rounded-lg overflow-hidden hover:shadow-md transition">
                                @if($p->photos->isNotEmpty())
                                    <img src="{{ asset('storage/' . $p->photos->first()->file_path) }}" 
                                         alt="{{ $p->title }}" 
                                         class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-48 bg-gray-100 flex items-center justify-center text-gray-400 font-medium">
                                        No Photos Uploaded
                                    </div>
                                @endif

                                <div class="p-4">
                                    <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-2 py-0.5 rounded">VERIFIED</span>
                                    <h2 class="text-lg font-bold mt-2">{{ $p->title }}</h2>
                                    <p class="text-gray-600">{{ $p->county }} &middot; {{ $p->location_description }}</p>
                                    <p class="mt-2">{{ number_format($p->size_acres, 2) }} acres</p>
                                    <p class="text-lg font-semibold mt-1">KES {{ number_format($p->price, 2) }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        {{ $parcels->links() }}
                    </div>
                @else
                    <p class="text-gray-600">No verified parcels match your search yet. Check back soon.</p>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>