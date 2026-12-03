<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Parcel;
use App\Models\SavedParcel;
use App\Models\UserNotification;
use Illuminate\Http\Request;

class ParcelInteractionController extends Controller
{
    public function save(Parcel $parcel)
    {
        abort_unless($parcel->status === 'Approved', 404);

        SavedParcel::firstOrCreate([
            'buyer_id' => auth()->id(),
            'parcel_id' => $parcel->id,
        ]);

        return back()->with('status', 'Parcel saved to your list.');
    }

    public function saved()
    {
        $saved = SavedParcel::with('parcel')
            ->where('buyer_id', auth()->id())
            ->latest()
            ->get();

        return view('buyer.saved', compact('saved'));
    }

    public function inquire(Request $r, Parcel $parcel)
    {
        abort_unless($parcel->status === 'Approved', 404);

        $data = $r->validate([
            'message' => 'required|string|max:1000',
        ]);

        $buyer = $r->user();

        Inquiry::create([
            'parcel_id' => $parcel->id,
            'buyer_id' => $buyer->id,
            'message' => $data['message'],
            'status' => 'New',
        ]);

        $contactParts = array_filter([
            "Buyer: {$buyer->name}",
            "Email: {$buyer->email}",
            !empty($buyer->phone) ? "Phone: {$buyer->phone}" : null,
        ]);

        $contactSummary = implode(' | ', $contactParts);

        UserNotification::create([
            'user_id' => $parcel->seller_id,
            'message' => "New inquiry on parcel {$parcel->parcel_number} ({$parcel->title}) — {$contactSummary} — \"{$data['message']}\"",
        ]);

        return back()->with('status', 'Inquiry sent to the seller with your contact details.');
    }
}