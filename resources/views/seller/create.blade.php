<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Submit Parcel for Verification') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200 p-6 md:p-8">

                <!-- Header Info Banner -->
                <div class="mb-6 pb-6 border-b border-gray-200">
                    <h1 class="text-2xl font-bold text-gray-900" style="font-weight: 800;">
                        Land Parcel Submission Form
                    </h1>
                    <p class="text-xs text-gray-600 mt-1">
                        Provide accurate plot details and attach legal ownership documentation. Your listing will undergo review by a Verification Officer before being published to the public marketplace.
                    </p>
                </div>

                @if($errors->any())
                    <div class="p-4 mb-6 bg-red-50 border border-red-300 text-red-700 rounded-lg text-xs font-semibold">
                        <p class="font-bold mb-1">Please correct the following errors:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('seller.parcels.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- Section 1: Parcel Basic Identification -->
                    <div class="space-y-4">
                        <h2 class="text-sm font-bold text-blue-700 uppercase tracking-wider border-b pb-1">
                            1. Parcel Identification
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">
                                    Parcel / LR Number *
                                </label>
                                <input type="text" name="parcel_number" placeholder="e.g. KAJ/OLTUROTO/1042" value="{{ old('parcel_number') }}" class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <p class="text-[10px] text-gray-400 mt-0.5">Official Land Reference number as shown on title deed.</p>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">
                                    Listing Title *
                                </label>
                                <input type="text" name="title" placeholder="e.g. 1/2 Acre Prime Commercial Plot" value="{{ old('title') }}" class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <p class="text-[10px] text-gray-400 mt-0.5">Descriptive headline for potential buyers.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Location, Size & Financial Details -->
                    <div class="space-y-4 pt-2">
                        <h2 class="text-sm font-bold text-blue-700 uppercase tracking-wider border-b pb-1">
                            2. Location & Financial Parameters
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">County *</label>
                                <input type="text" name="county" list="kenya-counties-seller" value="{{ old('county') }}" placeholder="Type to filter county..." class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <datalist id="kenya-counties-seller">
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

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Specific Location / Area *</label>
                                <input type="text" name="location_description" placeholder="e.g. Kitengela Acacia, near New Valley" value="{{ old('location_description') }}" class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Land Use / Zoning Category *</label>
                                <select name="zoning_type" class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                    <option value="">-- Select Category --</option>
                                    <option value="Residential" {{ old('zoning_type') === 'Residential' ? 'selected' : '' }}>Residential</option>
                                    <option value="Agricultural" {{ old('zoning_type') === 'Agricultural' ? 'selected' : '' }}>Agricultural</option>
                                    <option value="Commercial" {{ old('zoning_type') === 'Commercial' ? 'selected' : '' }}>Commercial</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Plot Size (Acres) *</label>
                                <input type="number" step="0.01" name="size_acres" placeholder="e.g. 0.5" value="{{ old('size_acres') }}" class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Asking Price (KES) *</label>
                                <input type="number" step="0.01" name="price" placeholder="e.g. 2500000" value="{{ old('price') }}" class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-gray-50 p-3 rounded-lg border border-gray-200">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Latitude (Optional)</label>
                                <input type="text" name="latitude" placeholder="e.g. -1.503421" value="{{ old('latitude') }}" class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Longitude (Optional)</label>
                                <input type="text" name="longitude" placeholder="e.g. 36.960124" value="{{ old('longitude') }}" class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Detailed Parcel Description</label>
                            <textarea name="description" rows="3" placeholder="Mention key features, accessibility, soil type, water/electricity connection..." class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <!-- Section 3: Verification Documents (Figure 4-10 Requirement) -->
                    <div class="space-y-4 pt-2">
                        <h2 class="text-sm font-bold text-blue-700 uppercase tracking-wider border-b pb-1">
                            3. Official Verification Documents (Required)
                        </h2>
                        <p class="text-xs text-gray-500">
                            Upload clear PDF or image files (Max 5MB each). These files are strictly reviewed by Verification Officers for authentic land ownership verification.
                        </p>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                                <label class="block text-xs font-bold text-gray-800 mb-1">Title Deed Document *</label>
                                <input type="file" name="title_deed" accept=".pdf,image/*" class="w-full text-[11px] text-gray-600 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                            </div>

                            <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                                <label class="block text-xs font-bold text-gray-800 mb-1">Survey Map Document *</label>
                                <input type="file" name="survey_map" accept=".pdf,image/*" class="w-full text-[11px] text-gray-600 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                            </div>

                            <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                                <label class="block text-xs font-bold text-gray-800 mb-1">Identification (ID / Passport) *</label>
                                <input type="file" name="identification" accept=".pdf,image/*" class="w-full text-[11px] text-gray-600 file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                            </div>
                        </div>
                    </div>

                    <!-- Section 4: Public Photos -->
                    <div class="space-y-4 pt-2 border-t pt-4">
                        <h2 class="text-sm font-bold text-gray-800 uppercase tracking-wider">
                            4. Parcel Gallery Photos (Optional)
                        </h2>

                        <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                            <label class="block text-xs font-bold text-gray-700 mb-1">Upload Site Photos (Up to 5 images)</label>
                            <input type="file" name="photos[]" multiple accept="image/*" class="w-full text-xs text-gray-600 file:mr-2 file:py-1.5 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-gray-200 file:text-gray-800 hover:file:bg-gray-300">
                            <p class="text-[10px] text-gray-400 mt-1">Upload clear photos showing plot boundaries, access roads, or surroundings.</p>
                        </div>
                    </div>

                    <!-- Submission Action -->
                    <div class="pt-4 border-t flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-3">
                        <a href="{{ route('seller.parcels.index') }}" class="px-5 py-2.5 text-center text-xs font-bold text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2.5 text-center text-xs font-bold text-white bg-blue-700 hover:bg-blue-800 rounded-lg shadow transition">
                            Submit Parcel for Verification
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>