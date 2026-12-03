<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Parcel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ParcelController extends Controller
{
    public function index()
    {
        $parcels = Auth::user()->parcels()->latest()->paginate(10);
        return view('seller.index', compact('parcels'));
    }

    public function create()
    {
        return view('seller.create');
    }

    public function destroy(Parcel $parcel)
    {
        if ($parcel->seller_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Delete associated document files from storage
        foreach ($parcel->documents as$doc) {
            Storage::delete($doc->file_path);
        }
        $parcel->documents()->delete();

        // Delete associated photo files from public storage
        foreach ($parcel->photos as$photo) {
            Storage::disk('public')->delete($photo->file_path);
        }
        $parcel->photos()->delete();

        // Delete parcel record
        $parcel->delete();

        return redirect()->route('seller.parcels.index')->with('status', 'Parcel listing removed.');
    }

    public function store(Request $r)
    {
        $validated =$r->validate([
            'parcel_number' => 'required|unique:parcels',
            'title' => 'required|max:150',
            'county' => 'required|max:50',
            'location_description' => 'required|max:255',
            'zoning_type' => 'required|string|in:Residential,Agricultural,Commercial',
            'size_acres' => 'required|numeric|min:0.01',
            'price' => 'required|numeric|min:1',
            'description' => 'nullable',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'title_deed' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'survey_map' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'identification' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'photos' => 'nullable|array|max:5',
            'photos.*' => 'image|mimes:jpeg,jpg,png,webp|max:5120',
        ]);

        $photos =$r->file('photos');
        $titleDeed =$r->file('title_deed');
        $surveyMap =$r->file('survey_map');
        $identification =$r->file('identification');

        unset($validated['title_deed'],$validated['survey_map'], $validated['identification'],$validated['photos']);

        DB::transaction(function () use ($validated, $titleDeed,$surveyMap, $identification,$photos) {
            $parcel = Auth::user()->parcels()->create(array_merge($validated, [
                'status' => 'Pending',
                'submitted_at' => now(),
            ]));

            $parcel->documents()->createMany([
                ['doc_type' => 'title_deed', 'file_path' => $titleDeed->store('private/documents/' .$parcel->id)],
                ['doc_type' => 'survey_map', 'file_path' => $surveyMap->store('private/documents/' .$parcel->id)],
                ['doc_type' => 'identification', 'file_path' => $identification->store('private/documents/' .$parcel->id)],
            ]);

            if ($photos) {
                foreach ($photos as $index =>$photoFile) {
                    $path =$photoFile->store('parcels/photos/' . $parcel->id, 'public');$parcel->photos()->create([
                        'file_path' => $path,
                        'is_primary' => $index === 0,
                    ]);
                }
            }
        });

        return redirect()->route('seller.parcels.index')->with('status', 'Parcel submitted for verification.');
    }
}