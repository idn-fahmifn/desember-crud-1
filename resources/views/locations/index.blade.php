<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Lokasi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between">
                        <h3 class="font-semibold text-lg">
                            Daftar lokasi penyimpanan barang
                        </h3>
                        <div class="">

                            <x-purple-button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'create-new')">
                                Tambah
                            </x-purple-button>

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



                    <div class="border border-1 mt-4 p-6 rounded overflow-hidden">
                        <table class="w-full">
                            <thead>
                                <th class="border-b text-start">Nama Lokasi</th>
                                <th class="border-b text-start">Jumlah Barang</th>
                                <th class="border-b text-start">Pilihan</th>
                            </thead>
                            <tbody>

                            @forelse ($locations as $loc)
                                <tr class="border-b">
                                    <td class="py-4 text-start">{{$loc->location_name}}</td>
                                    <td class="py-4 text-start">{{$loc->item_count}} barang</td>
                                    <td class="py-4 text-start">
                                        <a href="{{route('location.show', $loc->uuid)}}" class="bg-purple-600 text-white px-4 text-xs py-2 pointer rounded hover:bg-purple-800">detail</a>
                                    </td>
                                </tr>
                            @empty

                            <tr>
                                <td colspan="3" class="py-8 text-center">Lokasi tidak ditemukan</td>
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
            <h3 class="text-slate-900 text-lg font-semibold">Tambah lokasi baru</h3>
            <form action="" method="post">
                <div class="py-2">
                    <label for="loc_name">Nama Lokasi</label>
                    <x-text-input type="text" name="loc_name" id="loc_name" class="w-full block mt-1" required :value="old('loc_name')" />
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
                                <input type="radio" name="ukuran" id="{{ $label }}" value="{{ $size }}" @checked(old('ukuran') == $size)>
                                <span class="ms-2 text-sm">{{$label}}</span>
                            </label>
                        </div>
                     @endforeach

                    <x-input-error :messages="$errors->get('ukuran')" />
                </div>

                <div class="py-2">
                    <label for="desc_loc">Deskripsi Ruangan</label>
                    <x-textarea name="desc_loc" id="desc_loc" class="block mt-1 w-full"></x-textarea>
                    <x-input-error :messages="$errors->get('desc_loc')" />
                </div>

                <div class="py-2">
                    <x-purple-button type="submit">Tambah</x-purple-button>
                </div>

            </form>
        </div>
    </x-modal>

</x-app-layout>
