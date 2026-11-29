<x-app-layout>
    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <!-- Photo Gallery Block -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    @forelse($parcel->photos as $photo)
                        <img src="{{ asset('storage/' . $photo->file_path) }}" 
                             alt="{{ $parcel->title }}" 
                             class="w-full h-56 object-cover rounded-lg shadow-sm border border-gray-200">
                    @empty
                        <div class="w-full h-48 bg-gray-100 flex items-center justify-center rounded-lg text-gray-400 col-span-3">
                            No parcel photos uploaded by seller.
                        </div>
                    @endforelse
                </div>

                <!-- Parcel Header & Details -->
                <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded">VERIFIED</span>
                <h1 class="text-2xl font-bold mt-2">{{ $parcel->title }}</h1>
                <p class="text-gray-600">{{ $parcel->county }} &middot; {{ $parcel->location_description }}</p>
                <p class="mt-4 text-lg font-semibold">KES {{ number_format($parcel->price, 2) }}</p>
                <p>{{ number_format($parcel->size_acres, 2) }} acres &middot; Parcel No. {{ $parcel->parcel_number }}</p>

                @if($parcel->description)
                    <p class="mt-4 text-gray-700">{{ $parcel->description }}</p>
                @endif

                <p class="text-sm text-gray-500 mt-2">Published {{ $parcel->published_at?->format('M d, Y') }}</p>

                <!-- Optional Google Maps Location -->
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

                <!-- Verification Audit Report -->
                @if($report)
                    <div class="mt-6 border-t pt-4">
                        <h2 class="font-bold">Verification report</h2>
                        <p>Decision: <strong>{{ $report->decision }}</strong></p>
                        <p class="text-sm text-gray-600">Verified by {{ $report->officer->name }} on {{ $report->created_at->format('M d, Y') }}</p>
                        <p class="mt-2 text-gray-700">{{ $report->comments }}</p>
                    </div>
                @endif

                <!-- Post-Approval Officer & Admin Takedown Controls -->
                @auth
                    @if(in_array(auth()->user()->role->name, ['Verification Officer', 'Super Admin']))
                        <div class="mt-8 pt-6 border-t border-red-200 bg-red-50 p-4 rounded-lg">
                            <h3 class="font-bold text-red-900 text-sm uppercase tracking-wider mb-2">
                                Administrative Takedown Controls
                            </h3>
                            <p class="text-xs text-red-700 mb-4">
                                Use this action to unlist this parcel if unethical behavior, ownership disputes, or misrepresentation are detected after publication.
                            </p>

                            <form action="{{ route('officer.decide', $parcel) }}" method="POST" onsubmit="return confirm('Revoke approval and immediately take down this listing from the public marketplace?');" class="space-y-3">
                                @csrf
                                <input type="hidden" name="decision" value="Rejected">

                                <div>
                                    <label class="block text-xs font-semibold text-gray-700 uppercase mb-1">
                                        Reason for Post-Approval Revocation / Unlisting *
                                    </label>
                                    <textarea name="comments" rows="3" class="w-full rounded-md border-red-300 text-sm shadow-sm focus:border-red-500 focus:ring-red-500" required placeholder="State specific audit finding, dispute, or violation..."></textarea>
                                </div>

                                <div class="flex justify-end">
                                    <button type="submit" class="bg-red-600 text-white text-xs uppercase font-bold px-4 py-2 rounded hover:bg-red-700 transition">
                                        Revoke Approval & Take Down Listing
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                @endauth

            </div>
        </div>
    </div>
</x-app-layout>