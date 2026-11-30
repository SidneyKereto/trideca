<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Verification Officer Audit Portal') }}
        </h2>
    </x-slot>

    @php
        $pendingKycCount = $pendingSellers->where('kyc_status', 'Pending')->count();
        $pendingParcelCount = $parcels->where('status', 'Pending')->count();
    @endphp

    <div class="py-8 bg-gray-50 min-h-screen" x-data="{ activeTab: 'sellers', kycModalOpen: false, selectedProfile: null }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg text-xs font-semibold shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Portal Header -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">
                        Verification Review Queue
                    </h1>
                    <p class="text-xs text-gray-600 mt-1">
                        Inspect seller identity credentials (National ID & KRA PIN) and audit land parcel title deeds for statutory compliance.
                    </p>
                </div>

                <div class="flex items-center space-x-3 bg-blue-50 border border-blue-200 px-4 py-2 rounded-lg">
                    <span class="text-xs font-bold text-blue-700 uppercase tracking-wider">Pending KYC:</span>
                    <span class="text-lg font-black text-blue-900">{{ $pendingKycCount }}</span>
                    <span class="text-gray-300">|</span>
                    <span class="text-xs font-bold text-blue-700 uppercase tracking-wider">Pending Land:</span>
                    <span class="text-lg font-black text-blue-900">{{ $pendingParcelCount }}</span>
                </div>
            </div>

            <!-- Portal Navigation Tabs -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-1.5 flex space-x-2">
                <button type="button"
                        @click="activeTab = 'sellers'"
                        :class="activeTab === 'sellers' ? 'bg-gray-900 text-white font-bold' : 'text-gray-600 hover:bg-gray-100 font-semibold'"
                        class="flex-1 py-2.5 px-4 rounded-lg text-xs transition flex items-center justify-center space-x-2">
                    <span>Seller KYC Approvals</span>
                    @if ($pendingKycCount > 0)
                        <span class="bg-amber-500 text-white font-extrabold px-2 py-0.5 rounded-full text-[10px]">
                            {{ $pendingKycCount }}
                        </span>
                    @endif
                </button>

                <button type="button"
                        @click="activeTab = 'parcels'"
                        :class="activeTab === 'parcels' ? 'bg-gray-900 text-white font-bold' : 'text-gray-600 hover:bg-gray-100 font-semibold'"
                        class="flex-1 py-2.5 px-4 rounded-lg text-xs transition flex items-center justify-center space-x-2">
                    <span>Land Parcel Audits</span>
                    @if ($pendingParcelCount > 0)
                        <span class="bg-amber-500 text-white font-extrabold px-2 py-0.5 rounded-full text-[10px]">
                            {{ $pendingParcelCount }}
                        </span>
                    @endif
                </button>
            </div>

            <!-- TAB 1: SELLER KYC APPROVALS -->
            <div x-show="activeTab === 'sellers'" class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200">
                <div class="p-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                    <div>
                        <h2 class="font-bold text-gray-800 text-sm">Seller Account KYC Registrations</h2>
                        <p class="text-[11px] text-gray-500">Verify identity documents and KRA PIN certificates before enabling seller access.</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-[11px] font-bold text-gray-600 uppercase tracking-wider">Seller Name</th>
                                <th scope="col" class="px-6 py-3 text-left text-[11px] font-bold text-gray-600 uppercase tracking-wider">Email & Phone</th>
                                <th scope="col" class="px-6 py-3 text-left text-[11px] font-bold text-gray-600 uppercase tracking-wider">ID Type & Number</th>
                                <th scope="col" class="px-6 py-3 text-left text-[11px] font-bold text-gray-600 uppercase tracking-wider">KRA PIN</th>
                                <th scope="col" class="px-6 py-3 text-center text-[11px] font-bold text-gray-600 uppercase tracking-wider">KYC Status</th>
                                <th scope="col" class="px-6 py-3 text-right text-[11px] font-bold text-gray-600 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @if ($pendingSellers->isNotEmpty())
                                @foreach ($pendingSellers as $sp)
                                    @php
                                        $kycPayload = [
                                            'id' => $sp->id,
                                            'name' => $sp->user->name ?? 'N/A',
                                            'email' => $sp->user->email ?? 'N/A',
                                            'id_type' => $sp->id_type,
                                            'id_number' => $sp->id_number,
                                            'kra_pin' => $sp->kra_pin,
                                            'kyc_status' => $sp->kyc_status,
                                            'id_doc_url' => route('officer.sellers.kyc.document', ['profile' => $sp->id, 'type' => 'id']),
                                            'kra_doc_url' => route('officer.sellers.kyc.document', ['profile' => $sp->id, 'type' => 'kra']),
                                            'action_url' => route('officer.sellers.kyc', $sp->id),
                                        ];
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 whitespace-nowrap text-xs font-bold text-gray-900">
                                            {{ $sp->user->name ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-700 font-mono">
                                            <div>{{ $sp->user->email ?? 'N/A' }}</div>
                                            <div class="text-[10px] text-gray-400 font-sans">{{ $sp->user->phone ?? 'No phone' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-xs font-mono text-gray-800 font-bold">
                                            {{ $sp->id_type }}: {{ $sp->id_number }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-xs font-mono text-blue-700 font-bold">
                                            {{ $sp->kra_pin }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <span @class([
                                                'inline-block text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border uppercase tracking-wider',
                                                'bg-green-100 text-green-800 border-green-300' => $sp->kyc_status === 'Verified',
                                                'bg-amber-100 text-amber-900 border-amber-300 animate-pulse' => $sp->kyc_status === 'Pending',
                                                'bg-red-100 text-red-900 border-red-300' => !in_array($sp->kyc_status, ['Verified', 'Pending']),
                                            ])>
                                                {{ $sp->kyc_status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-xs font-medium">
                                            <button type="button"
                                                    @click='selectedProfile = @json($kycPayload); kycModalOpen = true;'
                                                    class="inline-block bg-blue-700 hover:bg-blue-800 text-white px-3.5 py-1.5 rounded-md text-xs font-bold transition shadow-sm">
                                                Inspect & Verify
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-500 text-xs italic">
                                        No seller KYC account registration requests found.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB 2: LAND PARCEL AUDITS -->
            <div x-show="activeTab === 'parcels'" class="bg-white overflow-hidden shadow-sm rounded-xl border border-gray-200">
                <div class="p-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                    <h2 class="font-bold text-gray-800 text-sm">Parcels Awaiting Review</h2>
                    <span class="text-xs text-gray-500">Sorted by: Submission Date</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-[11px] font-bold text-gray-600 uppercase tracking-wider">Parcel LR No</th>
                                <th scope="col" class="px-6 py-3 text-left text-[11px] font-bold text-gray-600 uppercase tracking-wider">Seller Details</th>
                                <th scope="col" class="px-6 py-3 text-left text-[11px] font-bold text-gray-600 uppercase tracking-wider">Location & County</th>
                                <th scope="col" class="px-6 py-3 text-left text-[11px] font-bold text-gray-600 uppercase tracking-wider">Submitted At</th>
                                <th scope="col" class="px-6 py-3 text-center text-[11px] font-bold text-gray-600 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-3 text-right text-[11px] font-bold text-gray-600 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @if ($parcels->isNotEmpty())
                                @foreach ($parcels as $parcel)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 whitespace-nowrap text-xs font-bold text-gray-900">
                                            {{ $parcel->parcel_number }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-700">
                                            <div class="font-bold text-gray-900">{{ $parcel->seller->name ?? 'N/A' }}</div>
                                            <div class="text-[10px] text-gray-500">{{ $parcel->seller->email ?? '' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-600">
                                            <span class="font-semibold text-gray-800">{{ $parcel->county }}</span>, {{ $parcel->sub_county ?? $parcel->location_description }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
                                            {{ $parcel->submitted_at?->format('M d, Y H:i') ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <span @class([
                                                'inline-block text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border uppercase tracking-wider',
                                                'bg-green-100 text-green-900 border-green-300' => $parcel->status === 'Approved',
                                                'bg-yellow-100 text-yellow-800 border-yellow-300 animate-pulse' => $parcel->status === 'Pending',
                                                'bg-red-100 text-red-900 border-red-300' => !in_array($parcel->status, ['Approved', 'Pending']),
                                            ])>
                                                {{ $parcel->status }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-xs font-medium">
                                            <a href="{{ route('officer.review', $parcel) }}" class="inline-block bg-blue-700 hover:bg-blue-800 text-white px-3.5 py-1.5 rounded-md text-xs font-bold transition shadow-sm">
                                                Audit Parcel
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-500 text-xs">
                                        <div class="space-y-1">
                                            <p class="font-bold text-gray-700">Queue is clear</p>
                                            <p class="text-gray-400">There are currently no pending land parcels requiring verification review.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Modal for Officer Seller KYC Document Inspection -->
            <div x-show="kycModalOpen"
                 x-cloak
                 class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm flex items-center justify-center p-4"
                 @keydown.escape.window="kycModalOpen = false">

                <div class="bg-white rounded-2xl max-w-xl w-full p-6 space-y-5 shadow-2xl border border-gray-200" @click.away="kycModalOpen = false">
                    <div class="flex justify-between items-center border-b border-gray-200 pb-3">
                        <h3 class="text-base font-extrabold text-gray-900">Seller KYC Document Verification</h3>
                        <button type="button" @click="kycModalOpen = false" class="text-gray-400 hover:text-gray-600 font-bold text-lg">✕</button>
                    </div>

                    <template x-if="selectedProfile">
                        <div class="space-y-4 text-xs">
                            <div class="grid grid-cols-2 gap-3 bg-gray-50 p-3.5 rounded-xl border border-gray-200">
                                <div>
                                    <span class="block text-[10px] text-gray-500 font-bold uppercase">Seller Name</span>
                                    <span class="font-extrabold text-gray-900" x-text="selectedProfile.name"></span>
                                </div>
                                <div>
                                    <span class="block text-[10px] text-gray-500 font-bold uppercase">Email</span>
                                    <span class="font-mono text-gray-700" x-text="selectedProfile.email"></span>
                                </div>
                                <div>
                                    <span class="block text-[10px] text-gray-500 font-bold uppercase" x-text="selectedProfile.id_type"></span>
                                    <span class="font-bold font-mono text-gray-900" x-text="selectedProfile.id_number"></span>
                                </div>
                                <div>
                                    <span class="block text-[10px] text-gray-500 font-bold uppercase">KRA PIN</span>
                                    <span class="font-bold font-mono text-blue-700" x-text="selectedProfile.kra_pin"></span>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-gray-700 uppercase mb-2">Uploaded Private Identity Files</label>
                                <div class="grid grid-cols-2 gap-3">
                                    <a :href="selectedProfile.id_doc_url" target="_blank" class="flex items-center justify-center space-x-1.5 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-2 px-3 rounded-lg border border-gray-300 transition">
                                        <span>View ID / Passport Scan</span>
                                    </a>
                                    <a :href="selectedProfile.kra_doc_url" target="_blank" class="flex items-center justify-center space-x-1.5 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-2 px-3 rounded-lg border border-gray-300 transition">
                                        <span>View KRA Certificate</span>
                                    </a>
                                </div>
                            </div>

                            <form :action="selectedProfile.action_url" method="POST" class="border-t border-gray-200 pt-4 space-y-3">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Audit Notes / Reason for Rejection</label>
                                    <textarea name="kyc_notes" rows="2" class="w-full text-xs rounded-lg border-gray-300 focus:ring-blue-500 focus:border-blue-500" placeholder="State any verification findings or discrepancies..."></textarea>
                                </div>

                                <div class="flex justify-end space-x-3 pt-1">
                                    <button type="submit" name="kyc_status" value="Rejected" onclick="return confirm('Reject seller KYC? Account will be suspended.');" class="bg-red-600 hover:bg-red-700 text-white font-bold px-4 py-2 rounded-lg transition">
                                        Reject
                                    </button>
                                    <button type="submit" name="kyc_status" value="Verified" onclick="return confirm('Approve seller KYC? Account will be activated.');" class="bg-green-700 hover:bg-green-800 text-white font-bold px-5 py-2 rounded-lg shadow-sm transition">
                                        Approve Seller
                                    </button>
                                </div>
                            </form>
                        </div>
                    </template>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>