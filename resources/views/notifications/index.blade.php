<x-app-layout>
<div class="max-w-3xl mx-auto p-6">
  <h1 class="text-xl font-bold mb-4">Notifications</h1>
  @if($notifications->count())
    <div class="space-y-2">
      @foreach($notifications as $n)
        <div class="bg-white shadow rounded p-4 flex justify-between items-center {{ $n->is_read ? 'opacity-70' : '' }}">
          <div>
            <p>{{ $n->message }}</p>
            <p class="text-sm text-gray-500">{{ $n->created_at->format('d M Y H:i') }}</p>
          </div>
          @unless($n->is_read)
            <form method="POST" action="{{ route('notifications.read', $n) }}">
              @csrf
              <button class="text-sm text-blue-700 underline">Mark read</button>
            </form>
          @endunless
        </div>
      @endforeach
    </div>
  @else
    <p class="text-gray-600">No notifications.</p>
  @endif
</div>
</x-app-layout>
