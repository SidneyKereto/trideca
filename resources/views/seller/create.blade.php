<x-app-layout>
    <div class="max-w-3xl mx-auto p-6 bg-white my-6 shadow rounded-lg">
        <h1 class="text-2xl font-bold mb-4 text-gray-800">Submit a Parcel for Verification</h1>
        
        @if($errors->any())
            <div class="p-3 mb-4 bg-red-100 border border-red-400 text-red-700 rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('seller.parcels.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700">Parcel / LR Number</label>
                <input name="parcel_number" placeholder="e.g. KAJ/OLTUROTO/1042" value="{{ old('parcel_number') }}" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Title</label>
                <input name="title" placeholder="e.g. 1/2 Acre Prime Commercial Plot" value="{{ old('title') }}" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">County</label>
                    <input name="county" placeholder="e.g. Kajiado" value="{{ old('county') }}" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Location / Town</label>
                    <input name="location_description" placeholder="e.g. Kitengela Acacia" value="{{ old('location_description') }}" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Size (Acres)</label>
                    <input name="size_acres" type="number" step="0.01" placeholder="e.g. 0.5" value="{{ old('size_acres') }}" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Price (KES)</label>
                    <input name="price" type="number" step="0.01" placeholder="e.g. 2500000" value="{{ old('price') }}" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500" required>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Latitude (Optional)</label>
                    <input name="latitude" placeholder="e.g. -1.503421" value="{{ old('latitude') }}" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Longitude (Optional)</label>
                    <input name="longitude" placeholder="e.g. 36.960124" value="{{ old('longitude') }}" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Description</label>
                <textarea name="description" rows="3" placeholder="Additional details..." class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
            </div>

            <div class="border-t pt-4 space-y-3">
                <h3 class="font-semibold text-gray-800">Verification Documents (PDF/Images, Max 5MB)</h3>
                <div>
                    <label class="block text-sm text-gray-600">Title Deed Document</label>
                    <input type="file" name="title_deed" class="w-full border rounded p-1" required>
                </div>
                <div>
                    <label class="block text-sm text-gray-600">Survey Map Document</label>
                    <input type="file" name="survey_map" class="w-full border rounded p-1" required>
                </div>
                <div>
                    <label class="block text-sm text-gray-600">Identification (ID / Passport)</label>
                    <input type="file" name="identification" class="w-full border rounded p-1" required>
                </div>
            </div>
            <div class="mt-4">
    <label class="block font-medium text-sm text-gray-700">Parcel Photos (Optional, up to 5 images)</label>
    <input type="file" name="photos[]" multiple accept="image/*" class="w-full rounded border-gray-300 mt-1">
</div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
                Submit for Verification
            </button>

        </form>
    </div>
</x-app-layout>