<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Parcel;
use App\Models\Role;
use App\Models\SystemAnnouncement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;

class AdminController extends Controller
{
    public function dashboard()
    {
        $counts = Parcel::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status');
        $stats = [
            'users' => User::count(),
            'parcels' => Parcel::count(),
            'approved' => Parcel::where('status', 'Approved')->count(),
            'pending' => Parcel::where('status', 'Pending')->count(),
        ];
        $activeAnnouncement = SystemAnnouncement::where('is_active', true)->latest()->first();

        return view('admin.dashboard', compact('counts', 'stats', 'activeAnnouncement'));
    }

    public function users()
    {
        $users = User::with('role')->latest()->get();

        return view('admin.users', compact('users'));
    }

    public function setStatus(Request $r, User $user)
    {
        $data = $r->validate([
            'status' => 'required|in:Active,Suspended',
        ]);

        $user->update(['status' => $data['status']]);

        return back()->with('status', $user->name . ' is now ' . $data['status'] . '.');
    }

    public function destroyParcel(Parcel $parcel)
    {
        foreach ($parcel->documents as $doc) {
            Storage::delete($doc->file_path);
        }
        $parcel->documents()->delete();

        foreach ($parcel->photos as $photo) {
            Storage::disk('public')->delete($photo->file_path);
        }
        $parcel->photos()->delete();

        $parcel->delete();

        return back()->with('status', 'Listing permanently removed by Administrator.');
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

        return redirect()->route('admin.users')->with('status', 'Officer account created.');
    }

    /**
     * Store and broadcast a new platform announcement.
     */
    public function storeAnnouncement(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:500',
            'type' => 'required|in:info,warning,danger',
        ]);

        // Deactivate older announcements so only the latest notice displays
        SystemAnnouncement::where('is_active', true)->update(['is_active' => false]);

        SystemAnnouncement::create([
            'message' => $request->message,
            'type' => $request->type,
            'is_active' => true,
            'created_by' => auth()->id(),
        ]);

        return back()->with('status', 'Platform announcement broadcasted successfully!');
    }

    /**
     * Dismiss an active broadcast notice.
     */
    public function dismissAnnouncement(SystemAnnouncement $announcement)
    {
        $announcement->update(['is_active' => false]);

        return back()->with('status', 'Announcement deactivated.');
    }
}