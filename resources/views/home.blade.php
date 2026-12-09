<x-app-layout>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Hero & Top Filter Bar --}}
            <div class="bg-white p-8 md:p-10 rounded-xl shadow-sm border border-gray-200 text-center">
                <h1 class="text-4xl md:text-5xl font-black tracking-tight text-gray-900 leading-tight">
                    Buy land with confidence.<br class="hidden sm:inline"> Every parcel is verified.
                </h1>
                <p class="text-base text-gray-600 mt-3 max-w-2xl mx-auto">
                    Search parcels whose title deeds and survey maps have been thoroughly checked by a Verification Officer.
                </p>

                <form method="GET" action="{{ route('home') }}" class="mt-8 max-w-5xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 bg-gray-50 p-4 rounded-lg border border-gray-200 text-left">
                    <div>
                        <label for="county" class="block text-xs font-bold text-gray-700 mb-1">County</label>
                        <input
                            id="county"
                            type="text"
                            name="county"
                            list="kenya-counties"
                            value="{{ request('county') }}"
                            placeholder="Type to filter county..."
                            class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                    </div>

                    <div>
                        <label for="max_price" class="block text-xs font-bold text-gray-700 mb-1">Max Price (KES)</label>
                        <input
                            id="max_price"
                            type="number"
                            name="max_price"
                            min="0"
                            value="{{ request('max_price') }}"
                            placeholder="Max price"
                            class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                    </div>

                    <div>
                        <label for="min_size" class="block text-xs font-bold text-gray-700 mb-1">Min Size (acres)</label>
                        <input
                            id="min_size"
                            type="number"
                            step="0.01"
                            min="0"
                            name="min_size"
                            value="{{ request('min_size') }}"
                            placeholder="e.g. 0.25"
                            class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                    </div>

                    <div>
                        <label for="land_use" class="block text-xs font-bold text-gray-700 mb-1">Land Use</label>
                        <select
                            id="land_use"
                            name="land_use"
                            class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                            <option value="">All Land Uses</option>
                            <option value="residential" @selected(request('land_use') === 'residential')>Residential</option>
                            <option value="agricultural" @selected(request('land_use') === 'agricultural')>Agricultural</option>
                            <option value="commercial" @selected(request('land_use') === 'commercial')>Commercial</option>
                        </select>
                    </div>

                    <div class="flex items-end sm:col-span-2 lg:col-span-1">
                        <button
                            type="submit"
                            class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs py-2.5 px-4 rounded-md transition shadow-sm cursor-pointer"
                        >
                            Search Verified Parcels
                        </button>
                    </div>
                </form>

                <datalist id="kenya-counties">
                    <option value="Baringo"><option value="Bomet"><option value="Bungoma"><option value="Busia">
                    <option value="Elgeyo Marakwet"><option value="Embu"><option value="Garissa"><option value="Homa Bay">
                    <option value="Isiolo"><option value="Kajiado"><option value="Kakamega"><option value="Kericho">
                    <option value="Kiambu"><option value="Kilifi"><option value="Kirinyaga"><option value="Kisii">
                    <option value="Kisumu"><option value="Kitui"><option value="Kwale"><option value="Laikipia">
                    <option value="Lamu"><option value="Machakos"><option value="Makueni"><option value="Mandera">
                    <option value="Marsabit"><option value="Meru"><option value="Migori"><option value="Mombasa">
                    <option value="Murang'a"><option value="Nairobi"><option value="Nakuru"><option value="Nandi">
                    <option value="Narok"><option value="Nyamira"><option value="Nyandarua"><option value="Nyeri">
                    <option value="Samburu"><option value="Siaya"><option value="Taita Taveta"><option value="Tana River">
                    <option value="Tharaka Nithi"><option value="Trans Nzoia"><option value="Turkana"><option value="Uasin Gishu">
                    <option value="Vihiga"><option value="Wajir"><option value="West Pokot">
                </datalist>
            </div>

            {{-- Results Header --}}
            <div class="flex flex-wrap justify-between items-center gap-2 bg-white px-5 py-4 rounded-lg border border-gray-200 shadow-sm">
                <div class="flex items-center gap-3">
                    <h2 class="font-bold text-gray-900 text-sm">
                        Verified parcels ({{ $parcels->total() }} {{ Str::plural('result', $parcels->total()) }})
                    </h2>

                    @if(request()->hasAny(['county', 'max_price', 'min_size', 'land_use']) && collect(request()->only(['county', 'max_price', 'min_size', 'land_use']))->filter()->isNotEmpty())
                        <a href="{{ route('home') }}" class="text-xs font-semibold text-blue-700 hover:text-blue-800 underline">
                            Clear filters
                        </a>
                    @endif
                </div>

                <span class="text-xs text-gray-500">Sort by: Newest</span>
            </div>

            {{-- Parcel Grid --}}
            @if($parcels->count())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($parcels as $p)
                        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
                            <div>
                                <div class="relative">
                                    @if($p->photos->isNotEmpty())
                                        <img
                                            src="{{ asset('storage/' . $p->photos->first()->file_path) }}"
                                            alt="{{ $p->title ?? 'Parcel ' . $p->parcel_number }}"
                                            class="w-full h-44 object-cover"
                                        >
                                    @else
                                        <div class="w-full h-44 bg-gray-100 flex items-center justify-center text-gray-400 text-xs font-medium border-b">
                                            Parcel photo
                                        </div>
                                    @endif

                                    <span class="absolute top-2 left-2 bg-green-100 text-green-900 text-[10px] font-extrabold px-2 py-0.5 rounded border border-green-400 shadow-sm uppercase tracking-wider">
                                        VERIFIED
                                    </span>
                                </div>

                                <div class="p-4 space-y-1">
                                    <p class="font-bold text-sm text-gray-900">Parcel {{ $p->parcel_number }}</p>
                                    <p class="text-xs text-gray-600">Location: {{ $p->location_description }}, {{ $p->county }}</p>
                                    <p class="text-xs text-gray-600">Size: {{ number_format($p->size_acres, 2) }} acres</p>
                                    @if(!empty($p->land_use))
                                        <p class="text-xs text-gray-600 capitalize">Land Use: {{ $p->land_use }}</p>
                                    @endif
                                    <p class="text-base font-extrabold text-gray-900 pt-1">
                                        KES {{ number_format($p->price, 2) }}
                                    </p>
                                </div>
                            </div>

                            <div class="p-4 pt-0 space-y-3">
                                <div class="grid grid-cols-2 gap-2">
                                    <a
                                        href="{{ route('parcels.show', $p) }}"
                                        class="text-center bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs py-2 rounded transition"
                                    >
                                        View Details
                                    </a>

                                    @auth
                                        <form action="{{ route('parcels.save', $p) }}" method="POST">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold text-xs py-2 rounded border border-gray-300 transition cursor-pointer"
                                            >
                                                Save Parcel
                                            </button>
                                        </form>
                                    @else
                                        <a
                                            href="{{ route('login') }}"
                                            class="text-center bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold text-xs py-2 rounded border border-gray-300 transition block"
                                        >
                                            Save Parcel
                                        </a>
                                    @endauth
                                </div>

                                <p class="text-[10px] text-gray-400 text-center italic border-t pt-2">
                                    Verified by: Verification Officer
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $parcels->withQueryString()->links() }}
                </div>
            @else
                <div class="bg-white p-10 text-center rounded-lg border border-gray-200 shadow-sm">
                    <p class="text-gray-600 text-sm">No verified parcels match your search yet.</p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>