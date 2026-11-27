<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-1">Verified land for sale in Kenya</h1>
                <p class="text-gray-600 mb-6">Every parcel listed here has been checked and approved by a Trideca verification officer. Unverified parcels are never shown.</p>

                <form method="GET" action="{{ route('home') }}" class="flex flex-wrap gap-3 mb-6">
                    <input name="county" placeholder="County" value="{{ request('county') }}" class="rounded border-gray-300">
                    <input name="max_price" placeholder="Max price (KES)" value="{{ request('max_price') }}" class="rounded border-gray-300">
                    <input name="min_size" placeholder="Min size (acres)" value="{{ request('min_size') }}" class="rounded border-gray-300">
                    <button class="bg-blue-700 text-white px-4 py-2 rounded">Search</button>
                    @if(request()->hasAny(['county', 'max_price', 'min_size']))
                        <a href="{{ route('home') }}" class="px-4 py-2 text-gray-600 underline">Clear</a>
                    @endif
                </form>

                @if($parcels->count())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($parcels as $p)
                            <a href="{{ route('parcels.show', $p) }}" class="block border rounded-lg p-4 hover:shadow-md">
                                <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">VERIFIED</span>
                                <h2 class="text-lg font-bold mt-2">{{ $p->title }}</h2>
                                <p class="text-gray-600">{{ $p->county }} &middot; {{ $p->location_description }}</p>
                                <p class="mt-2">{{ number_format($p->size_acres, 2) }} acres</p>
                                <p class="text-lg font-semibold">KES {{ number_format($p->price, 2) }}</p>
                            </a>
                        @endforeach
                    </div>
                    <div class="mt-6">{{ $parcels->links() }}</div>
                @else
                    <p class="text-gray-600">No verified parcels match your search yet. Check back soon.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
