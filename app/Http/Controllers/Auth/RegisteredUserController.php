<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\SellerProfile;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $roles = Role::whereIn('name', ['Buyer', 'Seller'])->get();
        return view('auth.register', compact('roles'));
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Base Registration Validation
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'account_type' => ['required', 'in:Buyer,Seller'],
            'phone' => ['required', 'string', 'max:20'],
        ];

        // 2. Strict Conditional Validation for Seller Role
        if ($request->account_type === 'Seller') {
            $rules['id_type'] = ['required', 'in:National ID,Passport'];
            $rules['id_number'] = ['required', 'string', 'max:50', 'unique:seller_profiles,id_number'];
            $rules['kra_pin'] = ['required', 'string', 'regex:/^[A-Z]{1}\d{9}[A-Z]{1}$/i', 'unique:seller_profiles,kra_pin'];
            $rules['id_document'] = ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'];
            $rules['kra_certificate'] = ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'];
        }

        $validated = $request->validate($rules);

        $role = Role::firstOrCreate(['name' => $request->account_type]);

        DB::transaction(function () use ($request, $validated, $role) {
            // 3. Create User with 'Pending' Status (Awaiting Approval)
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role_id' => $role->id,
                'phone' => $validated['phone'],
                'status' => 'Pending', // Enforces pending state on registration
            ]);

            // 4. Create Seller KYC Profile if Account Type is Seller
            if ($request->account_type === 'Seller') {
                $idPath = $request->file('id_document')->store('kyc/identity_docs', 'local');
                $kraPath = $request->file('kra_certificate')->store('kyc/kra_certs', 'local');

                SellerProfile::create([
                    'user_id' => $user->id,
                    'id_type' => $validated['id_type'],
                    'id_number' => strtoupper($validated['id_number']),
                    'kra_pin' => strtoupper($validated['kra_pin']),
                    'id_document_path' => $idPath,
                    'kra_cert_path' => $kraPath,
                    'kyc_status' => 'Pending',
                ]);
            }

            event(new Registered($user));
            // Removed Auth::login($user) to prevent unapproved session creation
        });

        return redirect()->route('login')->with('status', 'Registration successful! Your account is currently Pending approval by an administrator or verification officer. Please check back after a day or two.');
    }
}