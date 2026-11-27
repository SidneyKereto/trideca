<x-app-layout>
<div class="max-w-5xl mx-auto p-6">
  <h1 class="text-xl font-bold mb-4">Users</h1>
  @if(session('status'))<p class="text-green-700 mb-3">{{ session('status') }}</p>@endif
  <a href="{{ route('admin.officers.create') }}" class="inline-block bg-gray-800 text-white px-4 py-2 rounded mb-4">Create officer account</a>
  <table class="w-full bg-white shadow rounded">
    <thead><tr class="text-left border-b"><th class="p-3">Name</th><th class="p-3">Email</th><th class="p-3">Role</th><th class="p-3">Phone</th><th class="p-3">Status</th><th class="p-3"></th></tr></thead>
    <tbody>
      @foreach($users as $u)
        <tr class="border-b">
          <td class="p-3">{{ $u->name }}</td>
          <td class="p-3">{{ $u->email }}</td>
          <td class="p-3">{{ $u->role->name }}</td>
          <td class="p-3">{{ $u->phone }}</td>
          <td class="p-3">{{ $u->status }}</td>
          <td class="p-3">
            @if($u->status === 'Active')
              <form method="POST" action="{{ route('admin.users.status', $u) }}">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="Suspended">
                <button class="text-red-700 underline">Suspend</button>
              </form>
            @else
              <form method="POST" action="{{ route('admin.users.status', $u) }}">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="Active">
                <button class="text-green-700 underline">Activate</button>
              </form>
            @endif
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>
</x-app-layout>
