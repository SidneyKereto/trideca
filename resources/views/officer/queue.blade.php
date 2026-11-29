<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Verification Officer Queue') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Queue Header & Status Summary (Figure 4-12) -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900" style="font-weight: 800;">
                        Verification Review Queue
                    </h1>
                    <p class="text-xs text-gray-600 mt-1">
                        Inspect seller title deeds, survey maps, and national ID credentials to verify land authenticity.
                    </p>
                </div>
                
                <div class="flex items-center space-x-3 bg-blue-50 border border-blue-200 px-4 py-2 rounded-lg">
                    <span class="text-xs font-bold text-blue-700 uppercase tracking-wider">Pending Audit:</span>
                    <span class="text-lg font-black text-blue-900">{{ count($parcels) }}</span>
                </div>
            </div>

            @if(session('status'))
                <div class="p-4 bg-green-50 border border-green-300 text-green-800 rounded-lg text-xs font-semibold shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Verification Queue Table Container (Figure 4-12) -->
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden">
                <div class="p-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                    <h2 class="font-bold text-gray-800 text-sm">Parcels Awaiting Review</h2>
                    <span class="text-xs text-gray-500">Sorted by: Submission Date (Oldest First)</span>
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
                            @forelse($parcels as $parcel)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap text-xs font-bold text-gray-900">
                                        {{ $parcel->parcel_number }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-700">
                                        <div class="font-bold text-gray-900">{{ $parcel->seller->name }}</div>
                                        <div class="text-[10px] text-gray-500">{{ $parcel->seller->email }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-600">
                                        <span class="font-semibold text-gray-800">{{ $parcel->county }}</span>, {{ $parcel->location_description }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
                                        {{ $parcel->submitted_at?->format('M d, Y H:i') ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="inline-block bg-yellow-100 text-yellow-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border border-yellow-300 uppercase tracking-wider">
                                            PENDING
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-xs font-medium">
                                        <a href="{{ route('officer.review', $parcel) }}" class="inline-block bg-blue-700 hover:bg-blue-800 text-white px-3.5 py-1.5 rounded-md text-xs font-bold transition shadow-sm">
                                            Audit Parcel
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-gray-500 text-xs">
                                        <div class="space-y-1">
                                            <p class="font-bold text-gray-700">Queue is clear</p>
                                            <p class="text-gray-400">There are currently no pending land parcels requiring verification review.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>