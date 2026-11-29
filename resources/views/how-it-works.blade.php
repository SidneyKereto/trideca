<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('How Trideca Works') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <div class="text-center space-y-3">
                <span class="text-xs font-bold text-blue-700 uppercase tracking-widest bg-blue-50 px-3 py-1 rounded-full border border-blue-200">
                    Platform Overview
                </span>
                <h1 class="text-4xl font-extrabold text-gray-900 tracking-tight" style="font-weight: 900;">
                    How Trideca Verification Works
                </h1>
                <p class="text-base text-gray-600 max-w-2xl mx-auto">
                    Trideca eliminates land fraud by verifying property ownership documents before any listing is published.
                </p>
            </div>

            <!-- Process Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pt-4">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex flex-col justify-between">
                    <div>
                        <div class="bg-blue-600 text-white font-extrabold text-lg w-10 h-10 flex items-center justify-center rounded-lg mb-4">
                            1
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Seller Submits Parcel</h3>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            The seller uploads official documentation—including title deed copies, survey maps, and legal identity credentials—for official inspection.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-gray-100 text-xs text-blue-600 font-semibold">
                        Status: Pending Verification
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex flex-col justify-between">
                    <div>
                        <div class="bg-blue-600 text-white font-extrabold text-lg w-10 h-10 flex items-center justify-center rounded-lg mb-4">
                            2
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Officer Audit & Verification</h3>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            A certified Verification Officer evaluates submitted documents against registry details, issuing an immutable verification report and decision.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-gray-100 text-xs text-blue-600 font-semibold">
                        Status: Approved / Returned / Rejected
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 flex flex-col justify-between">
                    <div>
                        <div class="bg-blue-600 text-white font-extrabold text-lg w-10 h-10 flex items-center justify-center rounded-lg mb-4">
                            3
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Public Listing & Inquiries</h3>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Only approved parcels are published on the marketplace. Buyers search verified land, review audit reports, save listings, and connect with sellers.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-gray-100 text-xs text-blue-600 font-semibold">
                        Status: Live on Marketplace
                    </div>
                </div>
            </div>

            <!-- Call to Action Banner -->
            <div class="bg-blue-700 text-white rounded-xl p-8 text-center shadow-sm space-y-4">
                <h2 class="text-2xl font-bold">Ready to search verified land in Kenya?</h2>
                <p class="text-sm text-blue-100 max-w-xl mx-auto">Explore verified parcels with transparent audit trail verification reports.</p>
                <div class="pt-2">
                    <a href="{{ route('home') }}" class="inline-block bg-white text-blue-700 font-bold text-xs uppercase tracking-wider px-6 py-3 rounded-lg hover:bg-blue-50 transition shadow">
                        Browse Marketplace
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>