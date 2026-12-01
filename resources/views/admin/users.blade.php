<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Account Management') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Admin Action Header -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900" style="font-weight: 800;">
                        Registered System Users
                    </h1>
                    <p class="text-xs text-gray-600 mt-1">
                        Monitor user permissions, manage access status, and provision new Verification Officers.
                    </p>
                </div>

                <a href="{{ route('admin.officers.create') }}" class="bg-gray-800 hover:bg-gray-900 text-white text-xs font-bold px-4 py-2.5 rounded-lg transition shadow-sm inline-flex items-center space-x-1">
                    <span>+ Create Officer Account</span>
                </a>
            </div>

            @if(session('status'))
                <div class="p-4 bg-green-50 border border-green-300 text-green-800 rounded-lg text-xs font-semibold shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-red-50 border border-red-300 text-red-800 rounded-lg text-xs font-semibold shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            <!-- User Management Data Table -->
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden">
                <div class="p-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                    <h2 class="font-bold text-gray-800 text-sm">All Accounts ({{ count($users) }})</h2>
                    <span class="text-xs text-gray-500">Sorted by: Account ID</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-100">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-[11px] font-bold text-gray-600 uppercase tracking-wider">User Name</th>
                            <th scope="col" class="px-6 py-3 text-left text-[11px] font-bold text-gray-600 uppercase tracking-wider">Email Address</th>
                            <th scope="col" class="px-6 py-3 text-left text-[11px] font-bold text-gray-600 uppercase tracking-wider">System Role</th>
                            <th scope="col" class="px-6 py-3 text-left text-[11px] font-bold text-gray-600 uppercase tracking-wider">Phone Number</th>
                            <th scope="col" class="px-6 py-3 text-center text-[11px] font-bold text-gray-600 uppercase tracking-wider">Account Status</th>
                            <th scope="col" class="px-6 py-3 text-right text-[11px] font-bold text-gray-600 uppercase tracking-wider">Status Action</th>
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($users as $u)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap text-xs font-bold text-gray-900">
                                    {{ $u->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-700">
                                    {{ $u->email }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs">
                                        <span class="inline-block bg-blue-50 text-blue-700 text-[10px] font-bold px-2 py-0.5 rounded border border-blue-200 uppercase">
                                            {{ $u->role->name }}
                                        </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-600">
                                    {{ $u->phone ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @if($u->status === 'Active')
                                        <span class="inline-block bg-green-100 text-green-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border border-green-300 uppercase tracking-wider">
                                                ACTIVE
                                            </span>
                                    @elseif($u->status === 'Terminated')
                                        <span class="inline-block bg-gray-200 text-gray-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border border-gray-400 uppercase tracking-wider">
                                                TERMINATED
                                            </span>
                                    @else
                                        <span class="inline-block bg-red-100 text-red-800 text-[10px] font-extrabold px-2.5 py-0.5 rounded-full border border-red-300 uppercase tracking-wider">
                                                SUSPENDED
                                            </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs font-medium">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        @if($u->status !== 'Terminated')
                                            @if($u->status === 'Active')
                                                <form method="POST" action="{{ route('admin.users.status', $u) }}" class="inline">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="status" value="Suspended">
                                                    <button type="submit" onclick="return confirm('Are you sure you want to suspend this user?')" class="bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 px-3 py-1 rounded text-xs font-bold transition">
                                                        Suspend
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.users.status', $u) }}" class="inline">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="status" value="Active">
                                                    <button type="submit" class="bg-green-50 hover:bg-green-100 text-green-700 border border-green-200 px-3 py-1 rounded text-xs font-bold transition">
                                                        Activate
                                                    </button>
                                                </form>
                                            @endif

                                            <form method="POST" action="{{ route('admin.users.terminate', $u) }}" class="inline">
                                                @csrf @method('PATCH')
                                                <button type="submit" onclick="return confirm('Are you sure you want to permanently terminate this user account?')" class="bg-gray-800 hover:bg-gray-900 text-white border border-gray-900 px-3 py-1 rounded text-xs font-bold transition">
                                                    Terminate
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-[11px] font-semibold text-gray-400 italic">No actions</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
