<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Parcel;
use App\Models\ParcelDocument;
use App\Models\SellerProfile;
use App\Models\UserNotification;
use App\Models\VerificationReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    /**
     * Display the Verification Officer Queue (Parcels & Seller KYC).
     */
    public function index()
    {
        // 1. Fetch Land Listings
        $parcels = Parcel::with('seller')
            ->orderByRaw("CASE WHEN status = 'Pending' THEN 1 WHEN status = 'Returned' THEN 2 ELSE 3 END")
            ->latest('submitted_at')
            ->get();

        // 2. Fetch Pending Seller Account KYC Profiles
        $pendingSellers = SellerProfile::with('user')
            ->orderByRaw("CASE WHEN kyc_status = 'Pending' THEN 1 ELSE 2 END")
            ->latest()
            ->get();

        return view('officer.queue', compact('parcels', 'pendingSellers'));
    }

    /**
     * Process Officer Decision on Seller Account KYC Application.
     */
    public function decideSellerKyc(Request $request, SellerProfile $profile)
    {
        $data = $request->validate([
            'kyc_status' => 'required|in:Verified,Rejected',
            'kyc_notes' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($data, $profile, $request) {
            // Update KYC profile
            $profile->update([
                'kyc_status' => $data['kyc_status'],
                'kyc_notes' => $data['kyc_notes'] ?? null,
                'verified_at' => $data['kyc_status'] === 'Verified' ? now() : null,
            ]);

            // Sync User status: Active if verified, Suspended if rejected
            $newAccountStatus = $data['kyc_status'] === 'Verified' ? 'Active' : 'Suspended';
            $profile->user->update(['status' => $newAccountStatus]);

            // Notify seller
            UserNotification::create([
                'user_id' => $profile->user_id,
                'message' => "KYC Audit Update: Your seller account identity verification has been marked as '{$data['kyc_status']}'.",
            ]);

            // Audit log entry
            AuditLog::create([
                'user_id' => $request->user()->id,
                'action' => 'seller_kyc_' . strtolower($data['kyc_status']),
                'details' => "Officer {$request->user()->name} reviewed Seller KYC for {$profile->user->name}: Marked as {$data['kyc_status']}.",
            ]);
        });

        return back()->with('status', "Seller KYC review complete: Marked as {$data['kyc_status']}.");
    }

    /**
     * Stream Private Seller Identity / KRA Certificate Files to Officer.
     */
    public function streamSellerDoc(SellerProfile $profile, string $type)
    {
        $filePath = match ($type) {
            'id' => $profile->id_document_path,
            'kra' => $profile->kra_cert_path,
            default => null,
        };

        if (!$filePath || !Storage::disk('local')->exists($filePath)) {
            abort(404, 'Requested verification document not found on secure storage.');
        }

        return response()->file(Storage::disk('local')->path($filePath));
    }

    /**
     * Display Detailed Parcel Audit Screen & Documents.
     */
    public function show(Parcel $parcel)
    {
        $parcel->load(['documents', 'seller.sellerProfile', 'verificationReports.officer']);
        return view('officer.review', compact('parcel'));
    }

    /**
     * Securely Stream Private Land Ownership Documents for Inspection.
     */
    public function document(ParcelDocument $document)
    {
        if (!Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'Requested parcel verification document not found on secure storage.');
        }

        return response()->file(Storage::disk('local')->path($document->file_path));
    }

    /**
     * Process Verification Officer Audit Decision & Statutory Checklist.
     */
    public function decide(Request $r, Parcel $parcel)
    {
        $isApproval = $r->input('decision') === 'Approved';
        [$decision, $parcelNumber] = DB::transaction(function () use ($r, $parcel, $isApproval) {
            $lockedParcel = Parcel::query()
                ->whereKey($parcel->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(in_array($lockedParcel->status, ['Pending', 'Returned'], true), 409);

            $approvalCheck = $isApproval ? ['required', 'accepted'] : ['nullable', 'boolean'];
            $data = $r->validate([
                'decision' => 'required|in:Approved,Rejected,Returned',
                'comments' => 'required|string|min:10|max:1000',
                'identity_matches' => $approvalCheck,
                'details_consistent' => $approvalCheck,
                'search_verified' => $approvalCheck,
                'green_card_verified' => $approvalCheck,
                'spousal_consent_verified' => $isApproval && $lockedParcel->ownership_type === 'Matrimonial'
                    ? ['required', 'accepted']
                    : ['nullable', 'boolean'],
                'beacons_confirmed' => $approvalCheck,
                'encumbrances_checked' => $approvalCheck,
                'official_search_number' => $isApproval
                    ? ['required', 'string', 'max:100']
                    : ['nullable', 'string', 'max:100'],
                'isk_surveyor_reg' => 'nullable|string|max:100',
            ]);

            $checklistData = [
                'identity_matches' => $r->boolean('identity_matches'),
                'details_consistent' => $r->boolean('details_consistent'),
                'official_search_verified' => $r->boolean('search_verified'),
                'green_card_verified' => $r->boolean('green_card_verified'),
                'spousal_consent_verified' => $r->boolean('spousal_consent_verified'),
                'beacons_confirmed' => $r->boolean('beacons_confirmed'),
                'encumbrances_checked' => $r->boolean('encumbrances_checked'),
                'official_search_number' => $data['official_search_number'] ?? null,
                'isk_surveyor_reg' => $data['isk_surveyor_reg'] ?? null,
            ];

            VerificationReport::create([
                'parcel_id' => $lockedParcel->id,
                'officer_id' => $r->user()->id,
                'decision' => $data['decision'],
                'comments' => $data['comments'],
                'surveyor_registration_number' => $data['isk_surveyor_reg'] ?? null,
                'audit_checklist' => $checklistData,
            ]);

            $isApproved = $data['decision'] === 'Approved';

            $lockedParcel->update([
                'status' => $data['decision'],
                'published_at' => $isApproved ? ($lockedParcel->published_at ?? now()) : null,
                'has_beacons_confirmed' => $r->boolean('beacons_confirmed'),
                'has_active_encumbrances' => !$r->boolean('encumbrances_checked'),
            ]);

            UserNotification::create([
                'user_id' => $lockedParcel->seller_id,
                'message' => "Audit Update: Parcel '{$lockedParcel->title}' (#{$lockedParcel->parcel_number}) has been marked as '{$data['decision']}'.",
            ]);

            AuditLog::create([
                'user_id' => $r->user()->id,
                'action' => 'parcel_review_' . strtolower($data['decision']),
                'details' => "Officer {$r->user()->name} reviewed Parcel #{$lockedParcel->parcel_number} ({$lockedParcel->title}): Marked as {$data['decision']}.",
            ]);

            return [$data['decision'], $lockedParcel->parcel_number];
        });

        return redirect()->route('officer.queue')->with('status', "Parcel #{$parcelNumber} audit completed successfully. Decision: {$decision}.");
    }
}