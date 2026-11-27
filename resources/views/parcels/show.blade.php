<x-app-layout>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">VERIFIED</span>
                <h1 class="text-2xl font-bold mt-2">{{ $parcel->title }}</h1>
                <p class="text-gray-600">{{ $parcel->county }} &middot; {{ $parcel->location_description }}</p>
                <p class="mt-4 text-lg font-semibold">KES {{ number_format($parcel->price, 2) }}</p>
                <p>{{ number_format($parcel->size_acres, 2) }} acres &middot; Parcel No. {{ $parcel->parcel_number }}</p>
                @if($parcel->description)
                    <p class="mt-4">{{ $parcel->description }}</p>
                @endif
                <p class="text-sm text-gray-500 mt-2">Published {{ $parcel->published_at?->format('d M Y') }}</p>

                @if($parcel->latitude && config('services.google_maps_key'))
                    <div id="map" style="height:300px" class="mt-6 rounded"></div>
                    <script>
                    function initMap(){
                      const p = {lat: {{ $parcel->latitude }}, lng: {{ $parcel->longitude }}};
                      const m = new google.maps.Map(document.getElementById('map'), {zoom: 15, center: p});
                      new google.maps.Marker({position: p, map: m});
                    }
                    </script>
                    <script async src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps_key') }}&callback=initMap"></script>
                @endif

                @if($report)
                    <div class="mt-6 border-t pt-4">
                        <h2 class="font-bold">Verification report</h2>
                        <p>Decision: <strong>{{ $report->decision }}</strong></p>
                        <p>Verified by {{ $report->officer->name }} on {{ $report->created_at->format('d M Y') }}</p>
                        <p class="mt-2">{{ $report->comments }}</p>
                        <p class="text-sm text-gray-500 mt-4">Trideca verification is a due-diligence aid. Buyers should still involve a lawyer and a licensed surveyor before payment.</p>
                    </div>
                @endif

                @auth
                    @if(auth()->user()->role->name === 'Buyer')
                        <div class="mt-6 border-t pt-4 flex gap-3">
                            <form method="POST" action="{{ route('parcels.save', $parcel) }}">
                                @csrf
                                <button class="bg-gray-800 text-white px-4 py-2 rounded">Save parcel</button>
                            </form>
                        </div>
                        <form method="POST" action="{{ route('parcels.inquire', $parcel) }}" class="mt-4 space-y-2">
                            @csrf
                            <label class="block font-medium">Send an inquiry to the seller</label>
                            <textarea name="message" required class="w-full rounded border-gray-300" rows="3" placeholder="I am interested in this parcel...">{{ old('message') }}</textarea>
                            <button class="bg-blue-700 text-white px-4 py-2 rounded">Send inquiry</button>
                        </form>
                    @endif
                @else
                    <p class="mt-6"><a href="{{ route('login') }}" class="underline text-blue-700">Log in</a> as a buyer to save this parcel or send an inquiry.</p>
                @endauth
            </div>
        </div>
    </div>
</x-app-layout>
