<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Document;
use App\Models\Parcel;
use App\Models\UserNotification;
use App\Models\VerificationReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ReviewController extends Controller
{
    public function index()
    {
        // Show pending parcels first, but officers can view all parcels if needed
        $parcels = Parcel::with('seller')->oldest('submitted_at')->get();
        return view('officer.queue', compact('parcels'));
    }

    public function show(Parcel $parcel)
    {
        $parcel->load('documents', 'seller', 'reports.officer');
        return view('officer.review', compact('parcel'));
    }

    public function document(Document $document)
    {
        return Storage::download($document->file_path);
    }

    public function decide(Request $r, Parcel $parcel)
    {
        $data = $r->validate([
            'decision' => 'required|in:Approved,Rejected,Returned',
            'comments' => 'required|string',
            'identity_matches' => 'nullable|boolean',
            'details_consistent' => 'nullable|boolean',
            'official_search_result' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($r, $parcel, $data) {
            VerificationReport::create([
                'parcel_id' => $parcel->id,
                'officer_id' => $r->user()->id,
                'decision' => $data['decision'],
                'comments' => $data['comments'],
                'checklist' => [
                    'identity_matches' => $r->boolean('identity_matches'),
                    'details_consistent' => $r->boolean('details_consistent'),
                    'official_search_result' => $data['official_search_result'] ?? null,
                ],
            ]);

            // If Approved, set timestamp. If Rejected/Returned, revoke timestamp to instantly remove from public search.
            $parcel->update([
                'status' => $data['decision'],
                'published_at' => $data['decision'] === 'Approved' ? ($parcel->published_at ?? now()) : null,
            ]);

            UserNotification::create([
                'user_id' => $parcel->seller_id,
                'message' => 'Parcel ' . $parcel->parcel_number . ' status updated to: ' . $data['decision'],
            ]);

            AuditLog::create([
                'user_id' => $r->user()->id,
                'action' => 'decision_' . strtolower($data['decision']),
                'details' => 'Parcel ' . $parcel->parcel_number . ' marked as ' . $data['decision'],
            ]);
        });

        return redirect()->route('officer.queue')->with('status', 'Parcel status updated successfully.');
    }
}