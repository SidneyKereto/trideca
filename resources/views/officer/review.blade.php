<x-app-layout>
    <div class="max-w-4xl mx-auto p-6 space-y-6">
        <div class="bg-white p-6 rounded-lg shadow">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Review Parcel: {{ $parcel->parcel_number }}</h1>
            <p class="text-sm text-gray-600">Submitted by <strong>{{ $parcel->seller->name }}</strong> ({{ $parcel->seller->email }})</p>
            
            <div class="grid grid-cols-2 gap-4 mt-4 pt-4 border-t text-sm">
                <div><strong>Title:</strong> {{ $parcel->title }}</div>
                <div><strong>County & Location:</strong> {{ $parcel->county }}, {{ $parcel->location_description }}</div>
                <div><strong>Size:</strong> {{ $parcel->size_acres }} Acres</div>
                <div><strong>Price:</strong> KES {{ number_format($parcel->price, 2) }}</div>
                <div><strong>Coordinates:</strong> {{ $parcel->latitude ?? 'N/A' }}, {{ $parcel->longitude ?? 'N/A' }}</div>
            </div>
            <div class="mt-4 text-sm">
                <strong>Description:</strong>
                <p class="text-gray-700 mt-1 bg-gray-50 p-3 rounded">{{ $parcel->description ?? 'No description provided.' }}</p>
            </div>
        </div>

        <!-- Secure Document Downloads -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-lg font-bold text-gray-800 mb-3">Submitted Title & Verification Documents</h2>
            <div class="flex flex-wrap gap-3">
                @foreach($parcel->documents as $doc)
                    <a href="{{ route('officer.document', $doc) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        📄 Download {{ ucfirst(str_replace('_', ' ', $doc->doc_type)) }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Officer Verification Form -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Official Verification Assessment</h2>
            
            @if($errors->any())
                <div class="p-3 mb-4 bg-red-100 border border-red-400 text-red-700 rounded text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('officer.decide', $parcel) }}" class="space-y-4">
                @csrf
                <div class="space-y-2 border-b pb-4">
                    <h3 class="text-sm font-semibold text-gray-700">Verification Checklist</h3>
                    <label class="flex items-center space-x-2 text-sm text-gray-700">
                        <input type="checkbox" name="identity_matches" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span>Identity of seller matches uploaded national ID / passport.</span>
                    </label>
                    <label class="flex items-center space-x-2 text-sm text-gray-700">
                        <input type="checkbox" name="details_consistent" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span>Parcel details match survey map boundaries and registry records.</span>
                    </label>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Official Search / Registry Reference</label>
                    <input name="official_search_result" placeholder="e.g. Lands Registry Ref: REG/2026/894" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Decision <span class="text-red-500">*</span></label>
                    <div class="flex space-x-6 mt-1">
                        <label class="flex items-center space-x-2 text-sm font-medium text-green-700">
                            <input type="radio" name="decision" value="Approved" required> <span>Approve & Publish</span>
                        </label>
                        <label class="flex items-center space-x-2 text-sm font-medium text-orange-700">
                            <input type="radio" name="decision" value="Returned"> <span>Return for Corrections</span>
                        </label>
                        <label class="flex items-center space-x-2 text-sm font-medium text-red-700">
                            <input type="radio" name="decision" value="Rejected"> <span>Reject Listing</span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Officer Comments / Detailed Feedback <span class="text-red-500">*</span></label>
                    <textarea name="comments" rows="3" class="w-full rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm" placeholder="Provide reason for approval or state what needs correction..." required></required></textarea>
                </div>

                <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-2.5 px-4 rounded transition">
                    Submit Verification Decision
                </button>
            </form>
        </div>
    </div>
</x-app-layout>