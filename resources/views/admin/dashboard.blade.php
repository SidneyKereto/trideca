<x-app-layout>
<div class="max-w-5xl mx-auto p-6">
  <h1 class="text-xl font-bold mb-4">Admin dashboard</h1>
  @if(session('status'))<p class="text-green-700 mb-3">{{ session('status') }}</p>@endif

  <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white shadow rounded p-4"><p class="text-sm text-gray-500">Users</p><p class="text-2xl font-bold">{{ $stats['users'] }}</p></div>
    <div class="bg-white shadow rounded p-4"><p class="text-sm text-gray-500">Parcels</p><p class="text-2xl font-bold">{{ $stats['parcels'] }}</p></div>
    <div class="bg-white shadow rounded p-4"><p class="text-sm text-gray-500">Approved</p><p class="text-2xl font-bold">{{ $stats['approved'] }}</p></div>
    <div class="bg-white shadow rounded p-4"><p class="text-sm text-gray-500">Pending</p><p class="text-2xl font-bold">{{ $stats['pending'] }}</p></div>
  </div>

  <div class="bg-white shadow rounded p-4 mb-6">
    <h2 class="font-bold mb-2">Parcels by status</h2>
    <div style="max-width: 420px"><canvas id="statusChart"></canvas></div>
  </div>

  <div class="flex gap-4">
    <a href="{{ route('admin.users') }}" class="bg-blue-700 text-white px-4 py-2 rounded">Manage users</a>
    <a href="{{ route('admin.officers.create') }}" class="bg-gray-800 text-white px-4 py-2 rounded">Create officer account</a>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('statusChart'), {
  type: 'pie',
  data: {
    labels: @json(array_keys($counts->toArray())),
    datasets: [{ data: @json(array_values($counts->toArray())) }]
  }
});
</script>
</x-app-layout>
