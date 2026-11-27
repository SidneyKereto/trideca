<x-app-layout>
    <div class="max-w-6xl mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">My Listed Parcels</h1>
            <a href="{{ route('seller.parcels.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded font-semibold text-sm">
                + Submit New Parcel
            </a>
        </div>

        @if(session('status'))
            <div class="p-3 mb-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Parcel No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title & Location</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price (KES)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Officer Feedback</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($parcels as $parcel)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap font-semibold text-sm text-gray-900">{{ $parcel->parcel_number }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                <div class="font-bold text-gray-800">{{ $parcel->title }}</div>
                                <div>{{ $parcel->county }}, {{ $parcel->location_description }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-semibold">{{ number_format($parcel->price, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="px-2 py-1 rounded-full text-xs font-bold 
                                    @if($parcel->status === 'Approved') bg-green-100 text-green-800
                                    @elseif($parcel->status === 'Pending') bg-yellow-100 text-yellow-800
                                    @elseif($parcel->status === 'Returned') bg-orange-100 text-orange-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ $parcel->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $parcel->reports()->latest()->first()?->comments ?? 'N/A' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">No parcels submitted yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>