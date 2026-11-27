<x-app-layout>
<div class="max-w-5xl mx-auto p-6">
  <h1 class="text-xl font-bold mb-4">Saved parcels</h1>
  @if(session('status'))<p class="text-green-700 mb-3">{{ session('status') }}</p>@endif
  @if($saved->count())
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
      @foreach($saved as $s)
        <a href="{{ route('parcels.show', $s->parcel) }}" class="block bg-white border rounded-lg p-4 hover:shadow-md">
          <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded">VERIFIED</span>
          <h2 class="text-lg font-bold mt-2">{{ $s->parcel->title }}</h2>
          <p class="text-gray-600">{{ $s->parcel->county }} &middot; {{ $s->parcel->location_description }}</p>
          <p class="mt-2">{{ number_format($s->parcel->size_acres, 2) }} acres</p>
          <p class="text-lg font-semibold">KES {{ number_format($s->parcel->price, 2) }}</p>
        </a>
      @endforeach
    </div>
  @else
    <p class="text-gray-600">You have not saved any parcels yet. Browse the <a href="{{ route('home') }}" class="underline text-blue-700">marketplace</a>.</p>
  @endif
</div>
</x-app-layout>
