<div>
<div class="container mx-auto p-1 mt-1">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Form Column -->
        <div class="bg-white">
        <h3 class="text-lg font-semibold mb-2">Tambah Layanan</h3>
            
            <!-- Form for Adding/Updating Service -->
            <form wire:submit="createLayanan">
                <!-- Kode Pelayanan -->
                <div class="mb-4">
                    <label for="newKodePelayanan" class="block text-sm font-medium text-gray-700 mb-1">Kode Pelayanan</label>
                    <input wire:model.defer="newKodePelayanan" id="newKodePelayanan" name="newKodePelayanan" type="text"
                        class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                    @error('newKodePelayanan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Nama Pelayanan -->
                <div class="mb-4">
                    <label for="newNamaPelayanan" class="block text-sm font-medium text-gray-700 mb-1">Nama Pelayanan</label>
                    <input wire:model.defer="newNamaPelayanan" id="newNamaPelayanan" name="newNamaPelayanan" type="text"
                        class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                    @error('newNamaPelayanan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Deskripsi -->
                <div class="mb-4">
                    <label for="newDeskripsi" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea wire:model.defer="newDeskripsi" id="newDeskripsi" name="newDeskripsi" rows="3"
                        class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md"></textarea>
                    @error('newDeskripsi') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label for="newStatus" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select wire:model.defer="newStatus" id="newStatus" name="newStatus"
                        class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                        <option value="">Pilih Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Tidak Aktif</option>
                    </select>
                    @error('newStatus') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Tambah Layanan
                </button>
            </form>
        </div>

        <!-- Table Column -->
        <div class="bg-white">
        <h3 class="text-lg font-semibold mb-2">Daftar Layanan</h3>
        <div class="overflow-x-auto shadow-md sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                            Kode Pelayanan
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                            Nama Pelayanan
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($layanans as $layanan)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $layanan->kode_pelayanan }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $layanan->nama_pelayanan }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($layanan->status == 'aktif')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 capitalize">
                                        {{ $layanan->status }}
                                    </span>
                                @elseif($layanan->status == 'nonaktif')
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 capitalize">
                                        {{ $layanan->status }}
                                    </span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 capitalize">
                                        {{ $layanan->status }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center">
                                    <button wire:click="editLayanan({{ $layanan->id_pelayanan }})"
                                        class="inline-flex items-center px-3 py-1 text-sm font-medium text-blue-600 rounded-md hover:bg-blue-100 transition-colors duration-200 mr-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        Edit
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        </div>
    </div>

    <!-- Modal -->
    <div wire:transition x-data="{ open: @entangle('modalOpen') }" x-show="open" @keydown.escape.window="open = false"
        class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity z-50">
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-lg mx-auto">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Edit Layanan</h3>

                    <form wire:submit.prevent="updateLayanan">
                        <!-- Kode Pelayanan -->
                        <div class="mb-4">
                            <label for="kode_pelayanan" class="block text-sm font-medium text-gray-700 mb-1">Kode Pelayanan</label>
                            <input wire:model.defer="kode_pelayanan" id="kode_pelayanan" name="kode_pelayanan" type="text"
                                class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                            @error('kode_pelayanan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- Nama Pelayanan -->
                        <div class="mb-4">
                            <label for="nama_pelayanan" class="block text-sm font-medium text-gray-700 mb-1">Nama Pelayanan</label>
                            <input wire:model.defer="nama_pelayanan" id="nama_pelayanan" name="nama_pelayanan" type="text"
                                class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                            @error('nama_pelayanan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select wire:model.defer="status" id="status" name="status"
                                class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Tidak Aktif</option>
                            </select>
                            @error('status') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex justify-end space-x-4">
                            <button type="button" @click="open = false"
                                class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Cancel
                            </button>
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</div>
