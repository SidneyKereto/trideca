<x-guest-layout>
    <div class="max-w-md mx-auto my-6 p-6 bg-white rounded-xl shadow-md border border-gray-100" x-data="{ accountType: '{{ old('account_type', 'Buyer') }}' }">
        <h2 class="text-2xl font-bold text-gray-900 text-center mb-6">Create Your Account</h2>

        <!-- Validation Errors -->
        <x-auth-session-status class="mb-4" :status="session('status')" />
        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <div class="text-xs font-bold text-red-800 uppercase tracking-wider mb-1">Registration Errors:</div>
                <ul class="list-disc list-inside text-xs text-red-700 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <!-- Name -->
            <div>
                <x-input-label for="name" :value="__('Full Name')" />
                <x-text-input id="name" class="block mt-1 w-full text-xs" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Johnson Kimani" />
            </div>

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email Address')" />
                <x-text-input id="email" class="block mt-1 w-full text-xs" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="jkimani@gmail.com" />
            </div>

            <!-- Phone Number -->
            <div>
                <x-input-label for="phone" :value="__('Phone Number')" />
                <x-text-input id="phone" class="block mt-1 w-full text-xs" type="text" name="phone" :value="old('phone')" required placeholder="0789657435" />
            </div>

            <!-- Account Role Selection -->
            <div>
                <x-input-label for="account_type" :value="__('I am a')" />
                <select id="account_type" name="account_type" x-model="accountType" class="block mt-1 w-full text-xs border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <option value="Buyer">Buyer</option>
                    <option value="Seller">Seller</option>
                </select>
            </div>

            <!-- Dynamic Seller Statutory KYC Section -->
            <div x-show="accountType === 'Seller'" x-cloak class="p-4 bg-amber-50/60 border border-amber-200 rounded-lg space-y-3">
                <div class="text-[11px] font-extrabold text-amber-900 uppercase tracking-wider border-b border-amber-200 pb-1">
                    🛡️ Statutory Identity Verification (Required for Sellers)
                </div>

                <!-- ID Type & ID Number -->
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <x-input-label for="id_type" :value="__('ID Type')" class="text-[11px]" />
                        <select id="id_type" name="id_type" class="block mt-1 w-full text-xs border-gray-300 rounded-md shadow-sm">
                            <option value="National ID" {{ old('id_type') == 'National ID' ? 'selected' : '' }}>National ID</option>
                            <option value="Passport" {{ old('id_type') == 'Passport' ? 'selected' : '' }}>Passport</option>
                        </select>
                    </div>
                    <div>
                        <x-input-label for="id_number" :value="__('ID / Passport No.')" class="text-[11px]" />
                        <x-text-input id="id_number" class="block mt-1 w-full text-xs" type="text" name="id_number" :value="old('id_number')" placeholder="12345678" />
                    </div>
                </div>

                <!-- KRA PIN -->
                <div>
                    <x-input-label for="kra_pin" :value="__('KRA PIN (Format: A012345678Z)')" class="text-[11px]" />
                    <x-text-input id="kra_pin" class="block mt-1 w-full text-xs uppercase" type="text" name="kra_pin" :value="old('kra_pin')" placeholder="A012345678Z" />
                </div>

                <!-- ID File Scan Upload -->
                <div>
                    <x-input-label for="id_document" :value="__('National ID / Passport Scan (PDF/Image max 5MB)')" class="text-[11px]" />
                    <input id="id_document" type="file" name="id_document" accept=".pdf,.jpg,.jpeg,.png" class="block mt-1 w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-amber-100 file:text-amber-800 hover:file:bg-amber-200" />
                </div>

                <!-- KRA Certificate Upload -->
                <div>
                    <x-input-label for="kra_certificate" :value="__('KRA PIN Certificate (PDF/Image max 5MB)')" class="text-[11px]" />
                    <input id="kra_certificate" type="file" name="kra_certificate" accept=".pdf,.jpg,.jpeg,.png" class="block mt-1 w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-amber-100 file:text-amber-800 hover:file:bg-amber-200" />
                </div>
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="block mt-1 w-full text-xs" type="password" name="password" required autocomplete="new-password" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full text-xs" type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>

            <div class="flex items-center justify-between pt-2">
                <a class="underline text-xs text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>

                <x-primary-button class="ms-4 text-xs">
                    {{ __('Register') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>