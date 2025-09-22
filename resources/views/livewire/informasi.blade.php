<div class="mt-2">
    @if (session()->has('message'))
        <div x-data="{ show: true }" x-show="show" class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <button type="button" @click="show = false" class="absolute top-0 right-0 mt-2 mr-2 text-green-500 hover:text-green-700">
                <svg class="fill-current h-6 w-6" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                    <title>Close</title>
                    <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                </svg>
            </button>
            <strong class="font-bold">Sukses!</strong>
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif
    @if (session()->has('error'))
        <div x-data="{ show: true }" x-show="show" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <button type="button" @click="show = false" class="absolute top-0 right-0 mt-2 mr-2 text-red-500 hover:text-red-700">
                <svg class="fill-current h-6 w-6" role="button" xmlns="http://www.w3.org/2000/svg
                " viewBox="0 0 20 20">
                    <title>Close</title>
                    <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                </svg>
            </button>
            <strong class="font-bold">Error!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    @endif

    <!-- create form update for nama, kota, logo, keterangan_touchscreen, pesan tv, pesan touchscreen with value from database -->
    <form wire:submit="updateAll" class="space-y-8">
        <!-- Group: Nama Website dan Kota -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama</label>
                <input type="text" id="nama" wire:model="nama" class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                @error('nama') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="kota" class="block text-sm font-medium text-gray-700">Kota</label>
                <input type="text" id="kota" wire:model="kota" class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                @error('kota') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Keterangan touchscreen -->
        <div>
            <label for="ket_touchscreen" class="block text-sm font-medium text-gray-700">Judul Touchscreen</label>
            <input type="text" id="ket_touchscreen" wire:model="ket_touchscreen" class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
            @error('ket_touchscreen') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>

        <!-- Group: Pesan TV dan Pesan Touchscreen -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="pesan_tv" class="block text-sm font-medium text-gray-700">Pesan TV</label>
                <textarea id="pesan_tv" wire:model="pesan_tv" rows="3" class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md"></textarea>
                @error('pesan_tv') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="pesan_touchscreen" class="block text-sm font-medium text-gray-700">Pesan Touchscreen</label>
                <textarea id="pesan_touchscreen" wire:model="pesan_touchscreen" rows="3" class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md"></textarea>
                @error('pesan_touchscreen') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Group for Primary color, Secondary, and Tertiary -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="primary_color" class="block text-sm font-medium text-gray-700">Primary Color</label>
                <select id="primary_color" wire:model="primary_color" class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                    <!-- Black and White -->
                    <option value="#000000">bg-black</option>
                    <option value="#FFFFFF">bg-white</option>
                    <!-- Yellow -->
                    <option value="#FEFCE8">bg-yellow-50</option>
                    <option value="#FEF9C3">bg-yellow-100</option>
                    <option value="#FEF08A">bg-yellow-200</option>
                    <option value="#FDE047">bg-yellow-300</option>
                    <option value="#FACC15">bg-yellow-400</option>
                    <option value="#EAB308">bg-yellow-500</option>
                    <option value="#CA8A04">bg-yellow-600</option>
                    <option value="#A16207">bg-yellow-700</option>
                    <option value="#854D0E">bg-yellow-800</option>
                    <option value="#713F12">bg-yellow-900</option>

                    <!-- Lime -->
                    <option value="#F7FEE7">bg-lime-50</option>
                    <option value="#ECFCCB">bg-lime-100</option>
                    <option value="#D9F99D">bg-lime-200</option>
                    <option value="#BEF264">bg-lime-300</option>
                    <option value="#A3E635">bg-lime-400</option>
                    <option value="#84CC16">bg-lime-500</option>
                    <option value="#65A30D">bg-lime-600</option>
                    <option value="#4D7C0F">bg-lime-700</option>
                    <option value="#3F6212">bg-lime-800</option>
                    <option value="#365314">bg-lime-900</option>

                    <!-- Green -->
                    <option value="#F0FDF4">bg-green-50</option>
                    <option value="#DCFCE7">bg-green-100</option>
                    <option value="#BBF7D0">bg-green-200</option>
                    <option value="#86EFAC">bg-green-300</option>
                    <option value="#4ADE80">bg-green-400</option>
                    <option value="#22C55E">bg-green-500</option>
                    <option value="#16A34A">bg-green-600</option>
                    <option value="#15803D">bg-green-700</option>
                    <option value="#166534">bg-green-800</option>
                    <option value="#14532D">bg-green-900</option>

                    <!-- Rose -->
                    <option value="#FFF1F2">bg-rose-50</option>
                    <option value="#FFE4E6">bg-rose-100</option>
                    <option value="#FECDD3">bg-rose-200</option>
                    <option value="#FDA4AF">bg-rose-300</option>
                    <option value="#FB7185">bg-rose-400</option>
                    <option value="#F43F5E">bg-rose-500</option>
                    <option value="#E11D48">bg-rose-600</option>
                    <option value="#BE123C">bg-rose-700</option>
                    <option value="#9F1239">bg-rose-800</option>
                    <option value="#881337">bg-rose-900</option>

                </select>
                @error('primary_color') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="secondary_color" class="block text-sm font-medium text-gray-700">Secondary Color</label>
                <select id="secondary_color" wire:model="secondary_color" class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                    <!-- Black and White -->
                    <option value="#000000">bg-black</option>
                    <option value="#FFFFFF">bg-white</option>
                    <!-- Yellow -->
                    <option value="#FEFCE8">bg-yellow-50</option>
                    <option value="#FEF9C3">bg-yellow-100</option>
                    <option value="#FEF08A">bg-yellow-200</option>
                    <option value="#FDE047">bg-yellow-300</option>
                    <option value="#FACC15">bg-yellow-400</option>
                    <option value="#EAB308">bg-yellow-500</option>
                    <option value="#CA8A04">bg-yellow-600</option>
                    <option value="#A16207">bg-yellow-700</option>
                    <option value="#854D0E">bg-yellow-800</option>
                    <option value="#713F12">bg-yellow-900</option>

                    <!-- Lime -->
                    <option value="#F7FEE7">bg-lime-50</option>
                    <option value="#ECFCCB">bg-lime-100</option>
                    <option value="#D9F99D">bg-lime-200</option>
                    <option value="#BEF264">bg-lime-300</option>
                    <option value="#A3E635">bg-lime-400</option>
                    <option value="#84CC16">bg-lime-500</option>
                    <option value="#65A30D">bg-lime-600</option>
                    <option value="#4D7C0F">bg-lime-700</option>
                    <option value="#3F6212">bg-lime-800</option>
                    <option value="#365314">bg-lime-900</option>

                    <!-- Green -->
                    <option value="#F0FDF4">bg-green-50</option>
                    <option value="#DCFCE7">bg-green-100</option>
                    <option value="#BBF7D0">bg-green-200</option>
                    <option value="#86EFAC">bg-green-300</option>
                    <option value="#4ADE80">bg-green-400</option>
                    <option value="#22C55E">bg-green-500</option>
                    <option value="#16A34A">bg-green-600</option>
                    <option value="#15803D">bg-green-700</option>
                    <option value="#166534">bg-green-800</option>
                    <option value="#14532D">bg-green-900</option>

                    <!-- Rose -->
                    <option value="#FFF1F2">bg-rose-50</option>
                    <option value="#FFE4E6">bg-rose-100</option>
                    <option value="#FECDD3">bg-rose-200</option>
                    <option value="#FDA4AF">bg-rose-300</option>
                    <option value="#FB7185">bg-rose-400</option>
                    <option value="#F43F5E">bg-rose-500</option>
                    <option value="#E11D48">bg-rose-600</option>
                    <option value="#BE123C">bg-rose-700</option>
                    <option value="#9F1239">bg-rose-800</option>
                    <option value="#881337">bg-rose-900</option>
                </select>
                @error('secondary_color') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="tertiary_color" class="block text-sm font-medium text-gray-700">Tertiary Color</label>
                <select id="tertiary_color" wire:model="tertiary_color" class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                    <!-- Black and White -->
                    <option value="#000000">bg-black</option>
                    <option value="#FFFFFF">bg-white</option>
                    <!-- Yellow -->
                    <option value="#FEFCE8">bg-yellow-50</option>
                    <option value="#FEF9C3">bg-yellow-100</option>
                    <option value="#FEF08A">bg-yellow-200</option>
                    <option value="#FDE047">bg-yellow-300</option>
                    <option value="#FACC15">bg-yellow-400</option>
                    <option value="#EAB308">bg-yellow-500</option>
                    <option value="#CA8A04">bg-yellow-600</option>
                    <option value="#A16207">bg-yellow-700</option>
                    <option value="#854D0E">bg-yellow-800</option>
                    <option value="#713F12">bg-yellow-900</option>

                    <!-- Lime -->
                    <option value="#F7FEE7">bg-lime-50</option>
                    <option value="#ECFCCB">bg-lime-100</option>
                    <option value="#D9F99D">bg-lime-200</option>
                    <option value="#BEF264">bg-lime-300</option>
                    <option value="#A3E635">bg-lime-400</option>
                    <option value="#84CC16">bg-lime-500</option>
                    <option value="#65A30D">bg-lime-600</option>
                    <option value="#4D7C0F">bg-lime-700</option>
                    <option value="#3F6212">bg-lime-800</option>
                    <option value="#365314">bg-lime-900</option>

                    <!-- Green -->
                    <option value="#F0FDF4">bg-green-50</option>
                    <option value="#DCFCE7">bg-green-100</option>
                    <option value="#BBF7D0">bg-green-200</option>
                    <option value="#86EFAC">bg-green-300</option>
                    <option value="#4ADE80">bg-green-400</option>
                    <option value="#22C55E">bg-green-500</option>
                    <option value="#16A34A">bg-green-600</option>
                    <option value="#15803D">bg-green-700</option>
                    <option value="#166534">bg-green-800</option>
                    <option value="#14532D">bg-green-900</option>

                    <!-- Rose -->
                    <option value="#FFF1F2">bg-rose-50</option>
                    <option value="#FFE4E6">bg-rose-100</option>
                    <option value="#FECDD3">bg-rose-200</option>
                    <option value="#FDA4AF">bg-rose-300</option>
                    <option value="#FB7185">bg-rose-400</option>
                    <option value="#F43F5E">bg-rose-500</option>
                    <option value="#E11D48">bg-rose-600</option>
                    <option value="#BE123C">bg-rose-700</option>
                    <option value="#9F1239">bg-rose-800</option>
                    <option value="#881337">bg-rose-900</option>
                </select>
                @error('tertiary_color') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
        </div>
        <div>
            <label for="logo" class="block text-sm font-medium text-gray-700">Logo</label>
            <div class="mt-1 flex items-center space-x-5">
                <div class="flex-shrink-0 h-24 w-24 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center">
                    @if ($logoUrl)
                        <img src="{{ $logoUrl }}" alt="Preview" class="h-full w-full object-cover">
                    @else
                        <svg class="h-full w-full text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    @endif
                </div>
                <div>
                    <input type="file" id="logo" wire:model="newLogo" class="sr-only">
                    <label for="logo" class="cursor-pointer inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Ubah logo
                    </label>
                    <div wire:loading wire:target="newLogo">Uploading...</div>
                    @error('newLogo') <span class="mt-2 text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div>
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Simpan
            </button>
        </div>
    </form>

</div>
