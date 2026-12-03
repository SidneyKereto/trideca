<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Parcel;
use App\Models\Role;
use App\Models\SellerProfile;
use App\Models\SystemAnnouncement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;

class AdminController extends Controller
{
    public function dashboard()
    {
        $counts = Parcel::selectRaw('status, count(*) c')
            ->groupBy('status')
            ->pluck('c', 'status');

        $stats = [
            'users' => User::count(),
            'parcels' => Parcel::count(),
            'approved' => Parcel::where('status', 'Approved')->count(),
            'pending' => Parcel::where('status', 'Pending')->count(),
            'pending_kyc' => SellerProfile::where('kyc_status', 'Pending')->count(),
        ];

        $activeAnnouncement = SystemAnnouncement::where('is_active', true)
            ->latest()
            ->first();

        return view('admin.dashboard', compact('counts', 'stats', 'activeAnnouncement'));
    }

    public function storeAnnouncement(Request $request)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'type' => ['required', 'in:info,warning,danger'],
        ]);

        DB::transaction(function () use ($data, $request) {
            SystemAnnouncement::where('is_active', true)->update(['is_active' => false]);

            $announcement = SystemAnnouncement::create([
                'message' => $data['message'],
                'type' => $data['type'],
                'is_active' => true,
                'created_by' => $request->user()->id,
            ]);

            if (class_exists(AuditLog::class)) {
                AuditLog::create([
                    'user_id' => $request->user()->id,
                    'action' => 'announcement_published',
                    'details' => "Published {$announcement->type} system announcement #{$announcement->id}.",
                ]);
            }
        });

        return back()->with('status', 'Broadcast notice published.');
    }

    public function dismissAnnouncement(Request $request, SystemAnnouncement $announcement)
    {
        DB::transaction(function () use ($announcement, $request) {
            $announcement->update(['is_active' => false]);

            if (class_exists(AuditLog::class)) {
                AuditLog::create([
                    'user_id' => $request->user()->id,
                    'action' => 'announcement_dismissed',
                    'details' => "Dismissed system announcement #{$announcement->id}.",
                ]);
            }
        });

        return back()->with('status', 'Active broadcast notice taken down.');
    }

    public function users()
    {
        $users = User::with(['role', 'sellerProfile'])->latest()->get();

        return view('admin.users', compact('users'));
    }

    /**
     * Account Activation & Suspension Toggle.
     */
    public function setStatus(Request $r, User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot suspend or terminate your own account.');
        }

        $data = $r->validate([
            'status' => 'required|in:Active,Suspended',
        ]);

        $user->update(['status' => $data['status']]);

        $actionText = $data['status'] === 'Suspended' ? 'suspended' : 'activated';

        return back()->with('status', "Account for {$user->name} is now {$actionText}.");
    }

    /**
     * Account Permanent Termination.
     */
    public function terminateUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot terminate your own account.');
        }

        $user->update(['status' => 'Terminated']);

        return back()->with('status', "Account for {$user->name} has been permanently terminated.");
    }

    /**
     * Seller KYC Identity Verification Engine.
     */
    public function verifyKyc(Request $r, SellerProfile $profile)
    {
        $data = $r->validate([
            'kyc_status' => 'required|in:Verified,Rejected',
            'kyc_notes' => 'nullable|string|max:500',
        ]);

        $profile->update([
            'kyc_status' => $data['kyc_status'],
            'kyc_notes' => $data['kyc_notes'] ?? null,
            'verified_at' => $data['kyc_status'] === 'Verified' ? now() : null,
        ]);

        return back()->with('status', "Seller KYC verification status updated to {$data['kyc_status']}.");
    }

    /**
     * Stream Private Seller Identification Documents securely to Admin.
     */
    public function streamKycDocument(SellerProfile $profile, string $type)
    {
        $filePath = match ($type) {
            'id' => $profile->id_document_path,
            'kra' => $profile->kra_cert_path,
            default => null,
        };

        if (! $filePath || ! Storage::disk('local')->exists($filePath)) {
            abort(404, 'Requested KYC document not found on secure storage.');
        }

        return response()->file(Storage::disk('local')->path($filePath));
    }

    /**
     * Permanent Parcel Purge (Soft Deletes preserving audit integrity).
     */
    public function destroyParcel(Parcel $parcel)
    {
        // Execute soft delete to keep historical Verification Reports intact
        $parcel->delete();

        return back()->with('status', 'Listing removed by Administrator. Audit trail preserved.');
    }

    public function createOfficer()
    {
        $roles = Role::whereIn('name', ['Verification Officer', 'Super Admin'])->get();

        return view('admin.create-officer', compact('roles'));
    }

    public function storeOfficer(Request $r)
    {
        $data = $r->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role_id' => ['required', 'exists:roles,id'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role_id' => $data['role_id'],
            'phone' => $data['phone'] ?? null,
            'status' => 'Active',
        ]);

        return redirect()
            ->route('admin.users')
            ->with('status', "Account created for {$data['name']}.");
    }
}