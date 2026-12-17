<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Lokasi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between">
                        <h3 class="font-semibold text-lg">
                            Detail Lokasi
                        </h3>
                        <div class="">

                            <form action="{{route('location.destroy', $location->uuid)}}" method="post">
                            @method('delete')    
                            
                                <x-danger-button onclick="return confirm('yakin mau menghapus lokasi {{$location->location_name}} ?')" type="submit">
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

                    <div class="border border-1 mt-4 py-6 rounded rounded-lg bg-purple-800 overflow-hidden">
                        <div class="p-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
                            <div class="my-2">
                                <p class="font-semibold text-xl text-white">Nama Lokasi</p>
                                <p class="mt-1 text-white">{{$location->location_name}}</p>
                            </div>
                            <div class="my-2">
                                <p class="font-semibold text-xl text-white">Ukuran Lokasi</p>
                                <p class="mt-1 text-white">{{$location->size === 'small' ? 'Ruangan Kecil' : ($location->size === 'medium' ? 'Ruangan Sedang' : 'Ruangan Besar') }}</p>
                            </div>
                            <div class="my-2">
                                <p class="font-semibold text-xl text-white">Tentang Lokasi</p>
                                <p class="mt-1 text-white">{{$location->desc}}</p>
                            </div>
                        </div>
                    </div>


                    <div class="border border-1 mt-4 p-6 rounded overflow-hidden">
                        <table class="w-full">
                            <thead>
                                <th class="border-b text-start">Nama Barang</th>
                                <th class="border-b text-start">Stok</th>
                                <th class="border-b text-start">Pilihan</th>
                            </thead>
                            <tbody>

                            @forelse ($items as $item)
                                <tr class="border-b">
                                    <td class="py-4 text-start">{{$item->item_name}}</td>
                                    <td class="py-4 text-start">{{$item->stock}} unit</td>
                                    <td class="py-4 text-start">
                                        <a href="" class="bg-purple-600 text-white px-4 text-xs py-2 pointer rounded hover:bg-purple-800">detail</a>
                                    </td>
                                </tr>
                            @empty

                            <tr>
                                <td colspan="3" class="py-8 text-center">Barang tidak ditemukan</td>
                            </tr>
                                
                            @endforelse

                                
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <x-modal name="create-new" :show="$errors->any()" focusable>
        <div class="p-8">
            <h3 class="text-slate-900 text-lg font-semibold">Edit lokasi</h3>
            <form action="{{route('location.update', $location->uuid)}}" method="post">
                @method('put')
                <div class="py-2">
                    <label for="loc_name">Nama Lokasi</label>
                    <x-text-input type="text" name="loc_name" id="loc_name" class="w-full block mt-1" required :value="old('loc_name', $location->location_name)" />
                    <x-input-error :messages="$errors->get('loc_name')" />
                </div>

                <div class="py-2">
                    <label for="">Ukuran Ruangan</label>
                    @php
                        $ukuran = [
                            'small' => 'small',
                            'medium' => 'medium',
                            'large' => 'large'
                        ]
                    @endphp

                    @foreach ($ukuran as $size => $label)
                        <div class="flex justify-between">
                            <label for="{{$label}}">
                                <input type="radio" name="ukuran" id="{{ $label }}" value="{{ $size }}" @checked(old('ukuran', $location->size) == $size)>
                                <span class="ms-2 text-sm">{{$label}}</span>
                            </label>
                        </div>
                     @endforeach

                    <x-input-error :messages="$errors->get('ukuran')" />
                </div>

                <div class="py-2">
                    <label for="desc_loc">Deskripsi Ruangan</label>
                    <x-textarea name="desc_loc" id="desc_loc" class="block mt-1 w-full">{{@old('desc_loc', $location->desc)}}</x-textarea>
                    <x-input-error :messages="$errors->get('desc_loc')" />
                </div>

                <div class="py-2">
                    <x-purple-button type="submit">Edit</x-purple-button>
                </div>

            </form>
        </div>
    </x-modal>

</x-app-layout>
