<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Parcel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ParcelController extends Controller
{
    public function index(Request $r)
    {
        $parcels = Parcel::where('seller_id', $r->user()->id)->latest()->get();
        return view('seller.index', compact('parcels'));
    }

    public function create()
    {
        return view('seller.create');
    }

    public function store(Request $r)
    {
        $file = 'required|file|mimes:pdf,jpg,jpeg,png|max:5120';
        $data = $r->validate([
            'parcel_number' => 'required|unique:parcels',
            'title' => 'required|max:150',
            'county' => 'required|max:50',
            'location_description' => 'required|max:255',
            'size_acres' => 'required|numeric|min:0.01',
            'price' => 'required|numeric|min:1',
            'description' => 'nullable',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'title_deed' => $file,
            'survey_map' => $file,
            'identification' => $file,
        ]);

        DB::transaction(function () use ($r, $data) {
            $parcel = Parcel::create([
                ...collect($data)->except(['title_deed', 'survey_map', 'identification'])->all(),
                'seller_id' => $r->user()->id,
                'status' => 'Pending',
                'submitted_at' => now(),
            ]);

            foreach (['title_deed', 'survey_map', 'identification'] as $type) {
                $parcel->documents()->create([
                    'doc_type' => $type,
                    'file_path' => $r->file($type)->store('parcels/' . $parcel->id),
                ]);
            }

            AuditLog::create([
                'user_id' => $r->user()->id,
                'action' => 'parcel_submitted',
                'details' => 'Parcel ' . $parcel->parcel_number,
            ]);
        });

        return redirect()->route('seller.parcels.index')->with('status', 'Parcel submitted successfully. Status: Pending verification.');
    }
}