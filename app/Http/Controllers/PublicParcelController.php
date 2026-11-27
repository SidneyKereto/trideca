<?php

namespace App\Http\Controllers;

use App\Models\Parcel;
use Illuminate\Http\Request;

class PublicParcelController extends Controller
{
    public function index(Request $r)
    {
        $parcels = Parcel::where('status', 'Approved')
            ->when($r->county, fn ($q, $v) => $q->where('county', 'like', '%' . $v . '%'))
            ->when($r->max_price, fn ($q, $v) => $q->where('price', '<=', $v))
            ->when($r->min_size, fn ($q, $v) => $q->where('size_acres', '>=', $v))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('home', compact('parcels'));
    }

    public function show(Parcel $parcel)
    {
        abort_unless($parcel->status === 'Approved', 404);
        $report = $parcel->reports()->with('officer')->latest()->first();
        return view('parcels.show', compact('parcel', 'report'));
    }
}
