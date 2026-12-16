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

                    <div class="border border-1 mt-4 p-6 rounded overflow-hidden">
                        <table class="w-full">
                            <thead>
                                <th class="border-b text-start">Nama Lokasi</th>
                                <th class="border-b text-start">Jumlah Barang</th>
                                <th class="border-b text-start">Pilihan</th>
                            </thead>
                            <tbody>
                                <tr class="border-b">
                                    <td class="py-4 text-start">Gudang A</td>
                                    <td class="py-4 text-start">40</td>
                                    <td class="py-4 text-start">
                                        <a href="" class="bg-red-600 text-white px-4 text-xs py-2 pointer rounded hover:bg-red-800">detail</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <x-modal name="create-new" :show="$errors->any()" focusable>

    </x-modal>

</x-app-layout>
