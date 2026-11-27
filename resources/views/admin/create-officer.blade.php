<x-app-layout>
<div class="max-w-3xl mx-auto p-6">
  <h1 class="text-xl font-bold mb-4">Create officer account</h1>
  @if($errors->any())<p class="text-red-600 mb-3">{{ $errors->first() }}</p>@endif
  <form method="POST" action="{{ route('admin.officers.store') }}" class="space-y-3 bg-white shadow rounded p-4">
    @csrf
    <div>
      <label class="block font-medium">Name</label>
      <input name="name" value="{{ old('name') }}" required class="w-full rounded border-gray-300">
    </div>
    <div>
      <label class="block font-medium">Email</label>
      <input name="email" type="email" value="{{ old('email') }}" required class="w-full rounded border-gray-300">
    </div>
    <div>
      <label class="block font-medium">Role</label>
      <select name="role_id" class="w-full rounded border-gray-300">
        @foreach($roles as $role)
          <option value="{{ $role->id }}">{{ $role->name }}</option>
        @endforeach
      </select>
    </div>
    <div>
      <label class="block font-medium">Phone</label>
      <input name="phone" value="{{ old('phone') }}" class="w-full rounded border-gray-300">
    </div>
    <div>
      <label class="block font-medium">Password</label>
      <input name="password" type="password" required class="w-full rounded border-gray-300">
    </div>
    <div>
      <label class="block font-medium">Confirm password</label>
      <input name="password_confirmation" type="password" required class="w-full rounded border-gray-300">
    </div>
    <button class="bg-blue-700 text-white px-4 py-2 rounded">Create account</button>
  </form>
</div>
</x-app-layout>
