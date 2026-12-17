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

                    <div class="border border-1 mt-4 py-6 rounded rounded-lg bg-purple-800 overflow-hidden">
                        <div class="p-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4">
                            <div class="my-2">
                                <p class="font-semibold text-xl text-white">Nama Barang</p>
                                <p class="mt-1 text-white">{{$item->item_name}}</p>
                            </div>
                            <div class="my-2">
                                <p class="font-semibold text-xl text-white">Stok</p>
                                <p class="mt-1 text-white"> {{$item->stock }} {{$item->stock <= 10 ? ' - stok menipis' : '' }}</p>
                            </div>
                            <div class="my-2">
                                <p class="font-semibold text-xl text-white">Lokasi Penyimpanan</p>
                                <p class="mt-1 text-white">{{$item->location->location_name}}</p>
                            </div>
                            <div class="my-2">
                                <p class="font-semibold text-xl text-white">Brand</p>
                                <p class="mt-1 text-white">{{$item->brand}}</p>
                            </div>
                        </div>
                        <div class="p-4 grid grid-cols-1 md:grid-cols-2">
                            <div class="my-2">
                                <p class="font-semibold text-xl text-white">Deskripsi</p>
                                <p class="mt-1 text-white">{{$item->desc}}</p>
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

</x-app-layout>
