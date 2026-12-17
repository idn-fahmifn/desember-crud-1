<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Barang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between">
                        <h3 class="font-semibold text-lg">
                            Detail {{ $item->item_name }}
                        </h3>
                        <div class="">
                            <form action="{{route('items.destroy', $item->uuid)}}" method="post">
                            @method('delete')    
                            
                                <x-danger-button onclick="return confirm('yakin mau menghapus barang {{$item->item_name}} ?')" type="submit">
                                    Hapus Lokasi
                                </x-danger-button>

                                <x-purple-button type="button" class="ms-4" x-data="" x-on:click.prevent="$dispatch('open-modal', 'create-new')">
                                    Edit
                                </x-purple-button>
                            </form>
                        </div>
                    </div>


                    @if (session('message'))
                     <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 5000)"
                        class="my-6 flex items-center justify-between bg-blue-100 border border-blue-300 text-blue-700 px-6 py-4 rounded-lg">

                        <span class="font-semibold capitalize">
                            {{ session('message') }}
                        </span>

                        <button @click="show = false">
                            ✕
                        </button>
                    </div>
                    @endif

                    <div class="border border-1 mt-4 py-6 rounded rounded-lg overflow-hidden">
                        <div class="p-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4">
                            <div class="my-2">
                                <p class="font-semibold text-xl">Nama Barang</p>
                                <p class="mt-1">{{$item->item_name}}</p>
                            </div>
                            <div class="my-2">
                                <p class="font-semibold text-xl">Stok</p>
                                <p class="mt-1"> {{$item->stock }} {{$item->stock <= 10 ? ' - stok menipis' : '' }}</p>
                            </div>
                            <div class="my-2">
                                <p class="font-semibold text-xl">Lokasi Penyimpanan</p>
                                <p class="mt-1">{{$item->location->location_name}}</p>
                            </div>
                            <div class="my-2">
                                <p class="font-semibold text-xl">Brand</p>
                                <p class="mt-1">{{$item->brand}}</p>
                            </div>
                        </div>
                        <div class="p-4 grid grid-cols-1 md:grid-cols-2">
                            <div class="my-2">
                                <p class="font-semibold text-xl">Deskripsi</p>
                                <p class="mt-1">{{$item->desc}}</p>
                            </div>
                            <div class="my-2">
                                <div class="rounded">
                                    <img src="{{asset('storage/images/items/'.$item->image)}}" width="240" alt="image barang">
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-modal name="create-new" :show="$errors->any()" focusable>
        <div class="p-8">
            <h3 class="text-slate-900 text-lg font-semibold">Edit Barang</h3>
            <form action="{{route('items.update', $item->uuid)}}" method="post" enctype="multipart/form-data">
                @method('put')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                    <div class="py-2">
                        <label for="item_name">Nama Barang</label>
                        <x-text-input type="text" name="item_name" id="item_name" class="w-full block mt-1" required :value="old('item_name', $item->item_name)" />
                        <x-input-error :messages="$errors->get('item_name')" />
                    </div>
                        <div class="py-2">
                        <label for="item_brand">Merk Barang</label>
                        <x-text-input type="text" name="item_brand" id="item_brand" class="w-full block mt-1" required :value="old('item_brand', $item->brand)" />
                        <x-input-error :messages="$errors->get('item_brand')" />
                    </div>
                </div>
                
                <div class="py-2">
                    <label for="item_name">Stok Barang</label>
                    <x-text-input type="number" name="stok" id="stok" class="w-full block mt-1" required :value="old('stok', $item->stock)" />
                    <x-input-error :messages="$errors->get('stok')" />
                </div>
                
                <div class="py-2">
                    <label for="penyimpanan">Lokasi penyimpanan</label>
                    <select name="penyimpanan" id="penyimpanan" class="w-full block mt-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="" disabled>pilih lokasi penyimpanan</option>
                        @forelse ($locations as $location)
                            <option value="{{$location->id}}" @selected(old('peyimpanan', $item->location_id) == $location->id) >{{$location->location_name}}</option>
                        @empty
                            <option value="" disabled>Lokasi kosong</option>
                        @endforelse
                    </select>
                    <x-input-error :messages="$errors->get('penyimpanan')" />
                </div>

                <div class="py-2">
                    <label for="item_name">Gambar</label>
                    <x-text-input type="file" accept="image/*" name="gambar" id="gambar" class="w-full block mt-1 text-xs py-6 px-2 border border-dashed" :value="old('gambar')" />
                    <x-input-error :messages="$errors->get('gambar')" />
                </div>

                <div class="py-2">
                    <label for="desc_barang">Deskripsi Barang</label>
                    <x-textarea name="desc_barang" id="desc_barang" class="block mt-1 w-full">{{@old('desc_barang', $item->desc)}}</x-textarea>
                    <x-input-error :messages="$errors->get('desc_barang')" />
                </div>

                <div class="py-2">
                    <x-purple-button type="submit">Tambah</x-purple-button>
                </div>

            </form>
        </div>
    </x-modal>

</x-app-layout>
