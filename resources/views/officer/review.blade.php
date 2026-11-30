<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Officer Parcel Audit & Verification') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- 1. Parcel Meta Information Card (Figure 4-11) -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 space-y-4">
                <div class="flex justify-between items-start border-b border-gray-200 pb-4">
                    <div>
                        <span class="text-xs font-bold text-blue-700 uppercase tracking-wider bg-blue-50 px-2.5 py-1 rounded border border-blue-200">
                            Verification Review
                        </span>
                        <h1 class="text-2xl font-bold text-gray-900 mt-2" style="font-weight: 800;">
                            Parcel LR: {{ $parcel->parcel_number }}
                        </h1>
                        <p class="text-xs text-gray-600 mt-0.5">
                            Submitted by: <strong class="text-gray-900">{{ $parcel->seller->name }}</strong> ({{ $parcel->seller->email }})
                        </p>
                    </div>
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-bold px-3 py-1 rounded-full border border-yellow-300">
                        {{ strtoupper($parcel->status) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-xs bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <div>
                        <span class="block text-gray-500 font-semibold">Title</span>
                        <strong class="text-gray-900 text-sm">{{ $parcel->title }}</strong>
                    </div>
                    <div>
                        <span class="block text-gray-500 font-semibold">County & Location</span>
                        <strong class="text-gray-900 text-sm">{{ $parcel->county }}, {{ $parcel->location_description }}</strong>
                    </div>
                    <div>
                        <span class="block text-gray-500 font-semibold">Size</span>
                        <strong class="text-gray-900 text-sm">{{ number_format($parcel->size_acres, 2) }} Acres</strong>
                    </div>
                    <div>
                        <span class="block text-gray-500 font-semibold">Asking Price</span>
                        <strong class="text-gray-900 text-sm">KES {{ number_format($parcel->price, 2) }}</strong>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="block text-gray-500 font-semibold">Coordinates</span>
                        <strong class="text-gray-900 text-sm">
                            {{ $parcel->latitude ?? 'N/A' }}, {{ $parcel->longitude ?? 'N/A' }}
                        </strong>
                    </div>
                </div>

                <div class="text-xs">
                    <span class="block text-gray-500 font-semibold mb-1">Seller Description</span>
                    <div class="text-gray-700 bg-gray-50 p-3 rounded-lg border border-gray-200 leading-relaxed">
                        {{ $parcel->description ?? 'No detailed description provided by seller.' }}
                    </div>
                </div>
            </div>

            <!-- 2. Secure Document Verification Downloads (Figure 4-11) -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 space-y-3">
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider border-b pb-2">
                    Submitted Ownership Documents
                </h2>
                <p class="text-xs text-gray-500">
                    Inspect uploaded legal attachments against official registry records before rendering your audit decision.
                </p>

                <div class="flex flex-wrap gap-3 pt-2">
                    @forelse($parcel->documents as $doc)
                        <a href="{{ route('officer.document', $doc) }}" target="_blank" class="inline-flex items-center space-x-2 px-4 py-2 border border-gray-300 rounded-lg text-xs font-bold text-gray-700 bg-white hover:bg-blue-50 hover:text-blue-700 hover:border-blue-300 transition shadow-sm">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                            <span>Download {{ ucfirst(str_replace('_', ' ', $doc->doc_type)) }}</span>
                        </a>
                    @empty
                        <p class="text-xs text-gray-500 italic">No verification documents attached to this parcel submission.</p>
                    @endforelse
                </div>
            </div>

            <!-- 3. Official Officer Verification Form (Figure 4-11) -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 space-y-4">
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider border-b pb-2">
                    Official Verification Assessment
                </h2>

                @if($errors->any())
                    <div class="p-3 bg-red-50 border border-red-300 text-red-700 rounded-lg text-xs font-semibold">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('officer.decide', $parcel) }}" class="space-y-5">
                    @csrf

                    <!-- Verification Checklists -->
                    <div class="space-y-2 bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <h3 class="text-xs font-bold text-gray-700 mb-2">Audit Compliance Check</h3>
                        <p class="text-[10px] text-gray-500 mb-3">
                            All applicable checks and the official search reference are required to approve a parcel. Spousal consent is required for matrimonial ownership.
                        </p>
                        <label class="flex items-center space-x-2 text-xs text-gray-700 cursor-pointer">
                            <input type="checkbox" name="identity_matches" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span>Identity of seller matches uploaded national ID / passport copy.</span>
                        </label>
                        <label class="flex items-center space-x-2 text-xs text-gray-700 cursor-pointer">
                            <input type="checkbox" name="details_consistent" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span>Parcel boundaries, size, and county match official survey map records.</span>
                        </label>
                        <label class="flex items-center space-x-2 text-xs text-gray-700 cursor-pointer">
                            <input type="checkbox" name="search_verified" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span>Official land search has been verified.</span>
                        </label>
                        <label class="flex items-center space-x-2 text-xs text-gray-700 cursor-pointer">
                            <input type="checkbox" name="green_card_verified" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span>Green card / land register has been verified.</span>
                        </label>
                        <label class="flex items-center space-x-2 text-xs text-gray-700 cursor-pointer">
                            <input type="checkbox" name="spousal_consent_verified" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span>Spousal consent has been verified where applicable.</span>
                        </label>
                        <label class="flex items-center space-x-2 text-xs text-gray-700 cursor-pointer">
                            <input type="checkbox" name="beacons_confirmed" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span>Parcel beacons have been confirmed.</span>
                        </label>
                        <label class="flex items-center space-x-2 text-xs text-gray-700 cursor-pointer">
                            <input type="checkbox" name="encumbrances_checked" value="1" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span>Land register has been checked for encumbrances.</span>
                        </label>
                    </div>

                    <!-- Lands Registry Reference Code -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">
                            Official Search / Registry Reference
                        </label>
                        <input type="text" name="official_search_number" placeholder="e.g. Lands Registry Ref: REG/2026/894" class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        <p class="text-[10px] text-gray-400 mt-0.5">Reference string generated from ministry land search audit.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">
                            Surveyor Registration Number
                        </label>
                        <input type="text" name="isk_surveyor_reg" placeholder="Optional" class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <!-- Audit Decision Radios -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-2">
                            Verification Decision <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <label class="flex items-center space-x-2 p-3 bg-green-50 border border-green-200 rounded-lg cursor-pointer hover:bg-green-100 transition">
                                <input type="radio" name="decision" value="Approved" class="text-green-600 focus:ring-green-500" required>
                                <span class="text-xs font-bold text-green-900">Approve & Publish</span>
                            </label>

                            <label class="flex items-center space-x-2 p-3 bg-orange-50 border border-orange-200 rounded-lg cursor-pointer hover:bg-orange-100 transition">
                                <input type="radio" name="decision" value="Returned" class="text-orange-600 focus:ring-orange-500">
                                <span class="text-xs font-bold text-orange-900">Return for Corrections</span>
                            </label>

                            <label class="flex items-center space-x-2 p-3 bg-red-50 border border-red-200 rounded-lg cursor-pointer hover:bg-red-100 transition">
                                <input type="radio" name="decision" value="Rejected" class="text-red-600 focus:ring-red-500">
                                <span class="text-xs font-bold text-red-900">Reject Listing</span>
                            </label>
                        </div>
                    </div>

                    <!-- Audit Comments -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">
                            Officer Audit Comments / Required Corrections <span class="text-red-500">*</span>
                        </label>
                        <textarea name="comments" rows="3" class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Provide justification for approval or explicitly state document discrepancies for the seller..." required></textarea>
                    </div>

                    <!-- Submission Button -->
                    <div class="pt-2">
                        <button type="submit" class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs py-3 px-4 rounded-lg shadow transition">
                            Submit Verification Audit Decision
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>