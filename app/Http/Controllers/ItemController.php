<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

use App\Models\{Item, Location};

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::all();
        $locations = Location::all();
        return view('items.index', compact('items', 'locations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'item_name' => ['required', 'string', 'min:2', 'max:50'],
            'item_brand' => ['required', 'string', 'min:2', 'max:50'],
            'stok' => ['required', 'integer', 'min:0', 'max:999'],
            'penyimpanan' => ['required', 'integer', 'exists:locations,id'],
            'gambar' => ['required', 'file', 'mimes:png,jpg,jpeg', 'max:2048'],
            'desc_barang' => ['required']
        ]);

        $simpan = [
            'item_name' => $request->item_name,
            'brand' => $request->item_brand,
            'stock' => $request->stok,
            'desc' => $request->desc_barang,
            'location_id' => $request->penyimpanan,
            'uuid' => Str::uuid7()
        ];

        $img = $request->file('gambar');
        $path = 'images/items';
        $format = $img->getClientOriginalExtension();
        $nama = 'items-image_'.now('Asia/jakarta')->format('Ymdhis').uniqid().'.'.$format; 
        $simpan['image'] = $nama;
        //items_image_20261217135250abcfek.jpg

        $img->storeAs($path, $nama, 'public');
        Item::create($simpan);
        return back()->with('message', 'Barang berhasil disimpan');
    }

    /**
     * Display the specified resource.
     */
    public function show($uuid)
    {
        $item = Item::where('uuid', $uuid)->firstOrFail();
        $locations = Location::all();
        return view('items.show', compact('item', 'locations'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $uuid)
    {
        $request->validate([
            'item_name' => ['required', 'string', 'min:2', 'max:50'],
            'item_brand' => ['required', 'string', 'min:2', 'max:50'],
            'stok' => ['required', 'integer', 'min:0', 'max:999'],
            'penyimpanan' => ['required', 'integer', 'exists:locations,id'],
            'gambar' => ['file', 'mimes:png,jpg,jpeg', 'max:2048'],
            'desc_barang' => ['required']
        ]);

        $simpan = [
            'item_name' => $request->item_name,
            'brand' => $request->item_brand,
            'stock' => $request->stok,
            'desc' => $request->desc_barang,
            'location_id' => $request->penyimpanan,
            'uuid' => Str::uuid7()
        ];

        $item = Item::where('uuid', $uuid)->first();

        // jika gambar diubah
        if($request->hasFile('gambar')){
            Storage::disk('public')->delete('images/items/' . $item->image);

            $img = $request->file('gambar');
            $path = 'images/items';
            $format = $img->getClientOriginalExtension();
            $nama = 'items-image_'.now('Asia/jakarta')->format('Ymdhis').uniqid().'.'.$format; 
            $simpan['image'] = $nama;
            //items_image_20261217135250abcfek.jpg

            $img->storeAs($path, $nama, 'public');

        }

        $item->update($simpan);
        return redirect()->route('items.show', $item->uuid)->with('message', 'Barang berhasil diubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($uuid)
    {
        $item = Item::where('uuid', $uuid)->first();
        Storage::disk('public')->delete('images/items/' . $item->image);
        $item->delete();
        return redirect()->route('items.index')->with('message', 'Barang berhasil dihapus');
    }
}
