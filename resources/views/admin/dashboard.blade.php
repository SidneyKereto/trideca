<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Super Admin Management Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Admin Welcome & Action Banner -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900" style="font-weight: 800;">
                        System Overview & Governance
                    </h1>
                    <p class="text-xs text-gray-600 mt-1">
                        Monitor platform analytics, manage registered user roles, and provision certified Verification Officer accounts.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.users') }}" class="bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold px-4 py-2.5 rounded-lg transition shadow-sm inline-flex items-center space-x-1">
                        <span>Manage Users</span>
                    </a>
                    <a href="{{ route('admin.officers.create') }}" class="bg-gray-800 hover:bg-gray-900 text-white text-xs font-bold px-4 py-2.5 rounded-lg transition shadow-sm inline-flex items-center space-x-1">
                        <span>+ Create Officer Account</span>
                    </a>
                </div>
            </div>

            @if(session('status'))
                <div class="p-4 bg-green-50 border border-green-300 text-green-800 rounded-lg text-xs font-semibold shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Broadcast System Notice Panel -->
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 space-y-4">
                <div class="flex justify-between items-center border-b pb-3">
                    <div>
                        <h2 class="font-bold text-gray-900 text-sm">📢 Broadcast Platform Notice</h2>
                        <p class="text-xs text-gray-500">Publish system maintenance alerts or updates across all platform pages.</p>
                    </div>
                    @if(isset($activeAnnouncement) && $activeAnnouncement)
                        <div class="flex items-center space-x-2">
                            <span class="text-[10px] font-bold bg-green-100 text-green-800 border border-green-300 px-2.5 py-1 rounded-full uppercase">
                                Active Notice Live
                            </span>
                            <form action="{{ route('admin.announcements.dismiss', $activeAnnouncement) }}" method="POST" class="inline">
                                @csrf 
                                @method('PATCH')
                                <button type="submit" class="bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold px-3 py-1 rounded border border-red-200 transition">
                                    Take Down
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

                <form action="{{ route('admin.announcements.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Notice Content *</label>
                        <input type="text" 
                               name="message" 
                               value="{{ old('message', $activeAnnouncement->message ?? '') }}"
                               placeholder="e.g. Dear Trideca users, the system will be maintained on Sat from 10:00 PM EAT." 
                               class="w-full text-xs rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                               required>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex space-x-4 text-xs font-semibold">
                            <label class="flex items-center space-x-1 cursor-pointer">
                                <input type="radio" name="type" value="info" {{ (isset($activeAnnouncement) && $activeAnnouncement->type === 'info') || !isset($activeAnnouncement) ? 'checked' : '' }} class="text-blue-600">
                                <span class="text-blue-800">Info (Blue)</span>
                            </label>
                            <label class="flex items-center space-x-1 cursor-pointer">
                                <input type="radio" name="type" value="warning" {{ isset($activeAnnouncement) && $activeAnnouncement->type === 'warning' ? 'checked' : '' }} class="text-yellow-600">
                                <span class="text-yellow-800">Warning (Yellow)</span>
                            </label>
                            <label class="flex items-center space-x-1 cursor-pointer">
                                <input type="radio" name="type" value="danger" {{ isset($activeAnnouncement) && $activeAnnouncement->type === 'danger' ? 'checked' : '' }} class="text-red-600">
                                <span class="text-red-800">Urgent (Red)</span>
                            </label>
                        </div>

                        <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold px-4 py-2 rounded-lg transition shadow-sm">
                            Publish Broadcast Notice
                        </button>
                    </div>
                </form>
            </div>

            <!-- 1. Performance Summary Metric Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex justify-between items-center">
                    <div>
                        <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Total Users</p>
                        <p class="text-2xl font-black text-gray-900 mt-1" style="font-weight: 900;">{{ number_format($stats['users']) }}</p>
                        <p class="text-[10px] text-gray-400 mt-0.5">Sellers, Buyers & Officers</p>
                    </div>
                    <div class="bg-blue-50 text-blue-700 p-3 rounded-lg font-bold text-sm">
                        👥
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex justify-between items-center">
                    <div>
                        <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Total Parcels</p>
                        <p class="text-2xl font-black text-gray-900 mt-1" style="font-weight: 900;">{{ number_format($stats['parcels']) }}</p>
                        <p class="text-[10px] text-gray-400 mt-0.5">Submitted platform listings</p>
                    </div>
                    <div class="bg-gray-100 text-gray-700 p-3 rounded-lg font-bold text-sm">
                        🗺️
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex justify-between items-center">
                    <div>
                        <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Approved Listings</p>
                        <p class="text-2xl font-black text-green-700 mt-1" style="font-weight: 900;">{{ number_format($stats['approved']) }}</p>
                        <p class="text-[10px] text-gray-400 mt-0.5">Live on Marketplace</p>
                    </div>
                    <div class="bg-green-50 text-green-700 p-3 rounded-lg font-bold text-sm">
                        ✅
                    </div>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 flex justify-between items-center">
                    <div>
                        <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Pending Audit</p>
                        <p class="text-2xl font-black text-yellow-600 mt-1" style="font-weight: 900;">{{ number_format($stats['pending']) }}</p>
                        <p class="text-[10px] text-gray-400 mt-0.5">Awaiting Review Officer</p>
                    </div>
                    <div class="bg-yellow-50 text-yellow-700 p-3 rounded-lg font-bold text-sm">
                        ⏳
                    </div>
                </div>
            </div>

            <!-- 2. Analytics & Visualizations Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Status Distribution Chart -->
                <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-gray-200 space-y-4">
                    <div class="flex justify-between items-center border-b pb-3">
                        <div>
                            <h2 class="font-bold text-gray-900 text-sm">Parcel Verification Distribution</h2>
                            <p class="text-xs text-gray-500">Breakdown of submitted parcels across verification stages</p>
                        </div>
                        <span class="text-[10px] font-bold bg-gray-100 text-gray-600 px-2 py-1 rounded">Live Data</span>
                    </div>

                    <div class="w-full flex justify-center py-2" style="max-height: 320px;">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>

                <!-- System Info & Quick Governance Sidebar -->
                <div class="lg:col-span-1 bg-white p-6 rounded-xl shadow-sm border border-gray-200 space-y-4">
                    <h2 class="font-bold text-gray-900 text-sm border-b pb-3">Governance Actions</h2>
                    
                    <div class="space-y-3">
                        <a href="{{ route('admin.users') }}" class="block p-3 rounded-lg border border-gray-200 hover:border-blue-400 hover:bg-blue-50 transition group">
                            <h3 class="text-xs font-bold text-gray-900 group-hover:text-blue-700">User Account Control</h3>
                            <p class="text-[11px] text-gray-500 mt-0.5">Deactivate suspicious accounts or update user access privileges.</p>
                        </a>

                        <a href="{{ route('admin.officers.create') }}" class="block p-3 rounded-lg border border-gray-200 hover:border-blue-400 hover:bg-blue-50 transition group">
                            <h3 class="text-xs font-bold text-gray-900 group-hover:text-blue-700">Provision Verification Officer</h3>
                            <p class="text-[11px] text-gray-500 mt-0.5">Register trusted officers to perform land registry document audits.</p>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Chart.js Integration -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('statusChart').getContext('2d');
            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: @json(array_keys($counts->toArray())),
                    datasets: [{
                        data: @json(array_values($counts->toArray())),
                        backgroundColor: [
                            '#15803d',
                            '#eab308',
                            '#f97316',
                            '#dc2626'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: {
                                    size: 11,
                                    weight: 'bold'
                                },
                                padding: 15
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>