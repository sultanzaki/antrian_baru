<div>
<div class="container mx-auto p-1 mt-1">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Form Column -->
        <div class="bg-white">
        <h3 class="text-lg font-semibold mb-2">Tambah Loket</h3>
            
            <!-- Form for Adding/Updating Service -->
            <!-- Form for Adding/Updating Service -->
            <form wire:submit="createLoket">
                <!-- Kode Loket -->
                <div class="mb-4">
                    <label for="newKodeLoket" class="block text-sm font-medium text-gray-700 mb-1">Kode Loket</label>
                    <input wire:model.defer="newKodeLoket" id="newKodeLoket" name="newKodeLoket" type="text"
                        class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                    @error('newKodeLoket') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Nama Loket -->
                <div class="mb-4">
                    <label for="newNamaLoket" class="block text-sm font-medium text-gray-700 mb-1">Nama Loket</label>
                    <input wire:model.defer="newNamaLoket" id="newNamaLoket" name="newNamaLoket" type="text"
                        class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                    @error('newNamaLoket') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- ID Pelayanan -->
                <div class="mb-4">
                    <label for="newIdPelayanan" class="block text-sm font-medium text-gray-700 mb-1">Layanan</label>
                    <select wire:model.defer="newIdPelayanan" id="newIdPelayanan" name="newIdPelayanan"
                        class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                        <option value="">Pilih Layanan</option>
                        @foreach($layanans as $layanan)
                            <option value="{{ $layanan->id_pelayanan }}">{{ $layanan->nama_pelayanan }}</option>
                        @endforeach
                    </select>
                    @error('newIdPelayanan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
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
                    Tambah Loket
                </button>
            </form>

        </div>

        <!-- Table Column -->
        <div class="bg-white">
        <h3 class="text-lg font-semibold mb-2">Daftar Loket</h3>
        <div class="overflow-x-auto shadow-md sm:rounded-lg">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Nama Layanan
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Nama Loket
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Status
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Aksi
                </th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($lokets as $loket)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        {{ $loket->layanan->nama_pelayanan }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        {{ $loket->nama_loket }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        @if($loket->status == 'aktif')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 capitalize">
                                {{ $loket->status }}
                            </span>
                        @elseif($loket->status == 'nonaktif')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800 capitalize">
                                {{ $loket->status }}
                            </span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 capitalize">
                                {{ $loket->status }}
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center">
                            <button wire:click="editLoket({{ $loket->id_loket }})"
                                class="inline-flex items-center px-3 py-1 text-sm font-medium text-blue-600 rounded-md hover:bg-blue-100 transition-colors duration-200 mr-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Edit
                            </button>
                            <button wire:click="openDeleteModal({{ $loket->id_loket }})"
                                class="inline-flex items-center px-3 py-1 text-sm font-medium text-red-600 rounded-md hover:bg-red-100 transition-colors duration-200">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Delete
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

    <div x-show="$wire.isDeleteModalOpen" class="fixed inset-0 z-10 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">Konfirmasi Hapus</h3>
                    <div class="mt-2">
                        <p class="text-sm text-gray-500">Apakah Anda yakin ingin menghapus data ini?</p>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button wire:click="deleteLoket" type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Hapus
                    <button wire:click="closeDeleteModal" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div wire:transition x-data="{ open: @entangle('modalOpen') }" x-show="open" @keydown.escape.window="open = false"
        class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity z-50">
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-lg mx-auto">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Edit Loket</h3>

                    <form wire:submit.prevent="updateLoket">
                        <!-- Kode Pelayanan -->
                        <div class="mb-4">
                            <label for="kode_loket" class="block text-sm font-medium text-gray-700 mb-1">Kode Loket</label>
                            <input wire:model.defer="kode_loket" id="kode_loket" name="kode_loket" type="text"
                                class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                            @error('kode_loket') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- Nama Pelayanan -->
                        <div class="mb-4">
                            <label for="nama_loket" class="block text-sm font-medium text-gray-700 mb-1">Nama Loket</label>
                            <input wire:model.defer="nama_loket" id="nama_loket" name="nama_loket" type="text"
                                class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                            @error('nama_loket') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- ID Pelayanan -->
                        <div class="mb-4">
                            <label for="id_pelayanan" class="block text-sm font-medium text-gray-700 mb-1">Pelayanan</label>
                            <select wire:model.defer="id_pelayanan" id="id_pelayanan" name="id_pelayanan"
                                class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                                <option value="">Pilih Pelayanan</option>
                                @foreach($layanans as $layanan)
                                    <option value="{{ $layanan->id_pelayanan }}">{{ $layanan->nama_pelayanan }}</option>
                                @endforeach
                            </select>
                            @error('id_pelayanan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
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
