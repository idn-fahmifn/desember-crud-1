<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

use App\Models\{Item, Location};

class LocationController extends Controller
{
    public function index()
    {
        return view('locations.index', [
            'locations' => Location::withCount('item')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'loc_name' => ['required', 'string', 'min:5', 'max:30'], 
            'ukuran' => ['required', 'in:small,medium,large'],
            'desc_loc' => ['required']
        ]);

        $simpan = [
            'location_name' => $request->loc_name,
            'size' => $request->ukuran,
            'desc' => $request->desc_loc,
            'uuid' => Str::uuid7()
        ];

        Location::create($simpan);
        return back()->with('message', 'Lokasi berhasil disimpan');
    }

    public function show($param)
    {
        $location = Location::where('uuid', $param)->firstOrFail();
        $items = Item::where('location_id', $location->id)->get();
        return view('locations.show', compact('location', 'items'));
    }

    public function update(Request $request, $param)
    {
        $request->validate([
            'loc_name' => ['required', 'string', 'min:5', 'max:30'], 
            'ukuran' => ['required', 'in:small,medium,large'],
            'desc_loc' => ['required']
        ]);

        $location = Location::where('uuid', $param)->first();

        $simpan = [
            'location_name' => $request->loc_name,
            'size' => $request->ukuran,
            'desc' => $request->desc_loc,
            'uuid' => Str::uuid7()
        ];

        $location->update($simpan);
        return redirect()->route('location.show', $location->uuid)->with('message', 'Lokasi berhasil diubah');
    }

    public function destroy($param)
    {
        $location = Location::where('uuid', $param)->first();
        $location->delete();
        return redirect()->route('location.index')
        ->with('message', 'Lokasi berhasil dihapus');
    }

}
