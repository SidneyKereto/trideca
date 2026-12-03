<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Parcel Details & Audit Report') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen" x-data="{ activeImage: null }">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Flash Status Messages -->
            @if(session('status'))
                <div class="p-4 bg-green-50 border border-green-300 text-green-900 rounded-lg text-xs font-bold shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-red-50 border border-red-300 text-red-900 rounded-lg text-xs font-bold shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200 p-6 md:p-8 space-y-6">

                <!-- 1. Strict Small Horizontal Filmstrip Tray-->
                <div>
                    <h2 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">
                        Parcel Media Gallery (Click thumbnail to expand)
                    </h2>
                    
                    <div class="flex items-center space-x-3 overflow-x-auto p-2 bg-gray-100 rounded-lg border border-gray-200" style="min-height: 112px; max-height: 120px;">
                        @if($parcel->photos->count() > 0)
                            @foreach($parcel->photos as $photo)
                                <div class="relative group cursor-pointer overflow-hidden rounded-md border-2 border-gray-800 bg-gray-900 shadow-sm"
                                     style="width: 96px; height: 96px; min-width: 96px; flex-shrink: 0;"
                                     @click="activeImage = '{{ asset('storage/' . $photo->file_path) }}'">
                                    <img src="{{ asset('storage/' . $photo->file_path) }}" 
                                         alt="{{ $parcel->title }}" 
                                         style="width: 96px; height: 96px; object-fit: cover;"
                                         class="group-hover:scale-105 transition duration-200">
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                                        <span class="text-white text-[10px] font-bold bg-black/80 px-1.5 py-0.5 rounded">🔍 View</span>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="w-full h-16 bg-white flex items-center justify-center rounded text-gray-400 text-xs font-medium border border-dashed border-gray-300">
                                No site photos uploaded by seller for this parcel.
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Lightbox Modal for Expanded Photo Viewing -->
                <div x-show="activeImage" 
                     x-cloak
                     @click.self="activeImage = null"
                     @keydown.escape.window="activeImage = null"
                     class="fixed inset-0 z-50 bg-black/80 backdrop-blur-sm flex items-center justify-center p-4"
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0">
                    
                    <div class="relative max-w-4xl w-full max-h-[90vh] flex flex-col items-center">
                        <button @click="activeImage = null" class="absolute -top-10 right-0 text-white font-bold text-sm bg-gray-800/80 hover:bg-gray-700 px-3 py-1 rounded-lg">
                            ✕ Close (ESC)
                        </button>
                        
                        <img :src="activeImage" class="max-w-full max-h-[85vh] object-contain rounded-lg shadow-2xl border border-gray-700">
                    </div>
                </div>

                <!-- 2. Header & Key Parcel Attributes -->
                <div class="border-t border-gray-200 pt-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="bg-green-100 text-green-900 text-xs font-extrabold px-3 py-1 rounded border border-green-400 shadow-sm uppercase tracking-wider" style="font-weight: 900;">
                            VERIFIED PARCEL
                        </span>
                        
                        <div class="flex items-center space-x-3">
                            @auth
                                @if(auth()->user()->role->name === 'Buyer')
                                    <form action="{{ route('parcels.save', $parcel) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-blue-50 hover:bg-blue-100 text-blue-800 border border-blue-300 text-xs font-bold px-3 py-1.5 rounded-lg transition shadow-sm inline-flex items-center space-x-1">
                                            <span>🔖 Bookmark / Save</span>
                                        </button>
                                    </form>
                                @endif
                            @endauth

                            <span class="text-xs text-gray-500">
                                Published: {{ $parcel->published_at?->format('M d, Y') ?? 'Recently' }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 tracking-tight" style="font-weight: 800;">
                            {{ $parcel->title }}
                        </h1>
                        <p class="text-sm text-gray-600 mt-1 font-medium">
                            📍 {{ $parcel->location_description }}, {{ $parcel->county }} County
                        </p>
                    </div>

                    <!-- Key Metrics Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 bg-gray-50 p-4 rounded-xl border border-gray-200">
                        <div>
                            <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Asking Price</span>
                            <span class="text-xl font-black text-gray-900" style="font-weight: 900;">KES {{ number_format($parcel->price, 2) }}</span>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Land Area</span>
                            <span class="text-base font-bold text-gray-800">{{ number_format($parcel->size_acres, 2) }} Acres</span>
                        </div>
                        <div>
                            <span class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider">Land Reference (LR)</span>
                            <span class="text-base font-bold text-blue-700">{{ $parcel->parcel_number }}</span>
                        </div>
                    </div>

                    @if($parcel->description)
                        <div class="space-y-1">
                            <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider">Property Description</h3>
                            <p class="text-xs text-gray-700 leading-relaxed bg-gray-50 p-4 rounded-lg border border-gray-200">
                                {{ $parcel->description }}
                            </p>
                        </div>
                    @endif
                </div>

                <!-- 3. Google Maps Integration -->
                @if($parcel->latitude && config('services.google_maps_key'))
                    <div class="border-t border-gray-200 pt-6 space-y-2">
                        <h3 class="text-xs font-bold text-gray-700 uppercase tracking-wider">Geographic Location Map</h3>
                        <div id="map" style="height:320px" class="w-full rounded-xl border border-gray-200 shadow-sm overflow-hidden"></div>
                        <script>
                            function initMap(){
                                const p = {lat: {{ $parcel->latitude }}, lng: {{ $parcel->longitude }}};
                                const m = new google.maps.Map(document.getElementById('map'), {zoom: 15, center: p});
                                new google.maps.Marker({position: p, map: m});
                            }
                        </script>
                        <script async src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google_maps_key') }}&callback=initMap"></script>
                    </div>
                @endif

                <!-- 4. Official Verification Audit Trail Report -->
                @if($report)
                    <div class="border-t border-gray-200 pt-6">
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-5 space-y-3">
                            <div class="flex justify-between items-center border-b border-blue-200 pb-2">
                                <h2 class="text-xs font-extrabold text-blue-900 uppercase tracking-wider flex items-center space-x-1">
                                    <span>🛡️ Official Verification Audit Trail</span>
                                </h2>
                                <span class="bg-blue-600 text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase">
                                    Status: {{ $report->decision }}
                                </span>
                            </div>

                            <div class="text-xs text-gray-700 space-y-2">
                                <p class="text-gray-600">
                                    Verified by Certified Officer: <strong class="text-gray-900">{{ $report->officer->name }}</strong> on 
                                    <strong class="text-gray-900">{{ $report->created_at->format('M d, Y') }}</strong>
                                </p>
                                
                                <div class="bg-white p-3 rounded-lg border border-blue-100 text-xs text-gray-800 italic">
                                    "{{ $report->comments }}"
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- 5. Buyer Contact & Inquiry Form -->
                @auth
                    @if(auth()->user()->role->name === 'Buyer')
                        <div class="border-t border-gray-200 pt-6">
                            <div class="bg-gray-50 border border-gray-300 rounded-xl p-6 space-y-4 shadow-sm">
                                <div class="border-b border-gray-200 pb-3">
                                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider flex items-center space-x-1">
                                        <span>✉️ Direct Buyer Inquiry to Verified Seller</span>
                                    </h3>
                                    <p class="text-xs text-gray-500 mt-0.5">
                                        Send a private inquiry or site visit request regarding LR #{{ $parcel->parcel_number }}.
                                    </p>
                                </div>

                                <form action="{{ route('parcels.inquire', $parcel) }}" method="POST" class="space-y-4">
                                    @csrf
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 uppercase mb-1">
                                            Message or Purchase Expression of Interest *
                                        </label>
                                        <textarea name="message" 
                                                  rows="3" 
                                                  class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                                                  required 
                                                  placeholder="Hello, I am interested in viewing this land parcel. Please get in touch with available schedule times."></textarea>
                                    </div>

                                    <div class="flex justify-end">
                                        <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold px-5 py-2.5 rounded-lg transition shadow-sm uppercase tracking-wider">
                                            Send Inquiry to Seller
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="border-t border-gray-200 pt-6">
                        <div class="bg-yellow-50 border border-yellow-200 p-4 rounded-xl text-xs text-yellow-800 font-semibold flex justify-between items-center">
                            <span>Log in as a Buyer account to send private inquiries or save this parcel.</span>
                            <a href="{{ route('login') }}" class="bg-yellow-700 text-white px-3 py-1.5 rounded-md text-xs font-bold hover:bg-yellow-800 transition">Log In</a>
                        </div>
                    </div>
                @endauth

                <!-- 6. Administrative Post-Approval Takedown Controls -->
                @auth
                    @if(in_array(auth()->user()->role->name, ['Verification Officer', 'Super Admin']))
                        <div class="border-t border-red-200 pt-6">
                            <div class="bg-red-50 border border-red-200 p-5 rounded-xl space-y-3">
                                <h3 class="font-bold text-red-900 text-xs uppercase tracking-wider">
                                    Administrative Takedown & Governance Controls
                                </h3>
                                <p class="text-xs text-red-700">
                                    Use this action to unlist this parcel if ownership disputes, document misrepresentation, or legal claims arise after publication.
                                </p>

                                <form action="{{ route('officer.decide', $parcel) }}" method="POST" onsubmit="return confirm('Revoke approval and immediately take down this listing from the public marketplace?');" class="space-y-3 pt-2">
                                    @csrf
                                    <input type="hidden" name="decision" value="Rejected">

                                    <div>
                                        <label class="block text-xs font-bold text-red-900 uppercase mb-1">
                                            Reason for Listing Revocation / Takedown *
                                        </label>
                                        <textarea name="comments" rows="3" class="w-full text-xs rounded-md border-red-300 shadow-sm focus:border-red-500 focus:ring-red-500" required placeholder="State specific audit finding, dispute, or violation..."></textarea>
                                    </div>

                                    <div class="flex justify-end">
                                        <button type="submit" class="bg-red-700 hover:bg-red-800 text-white text-xs font-bold px-4 py-2 rounded-lg transition shadow-sm uppercase tracking-wider">
                                            Revoke Approval & Take Down Listing
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif
                @endauth

            </div>
        </div>
    </div>
</x-app-layout>