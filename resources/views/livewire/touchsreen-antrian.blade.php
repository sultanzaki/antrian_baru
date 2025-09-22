<div class="flex flex-col min-h-screen" style="background-color: {{ $websiteData->primary_color }}">
    <main class="flex-grow p-3 sm:p-12 flex justify-center items-center">
        <div class="w-full mx-auto">
            <div class="rounded-3xl py-5 px-12 mb-6 shadow-xl flex flex-col items-center justify-center" style="background-color: {{ $websiteData->secondary_color }}">
                <img src="{{ asset('storage/bjb.png') }}" class="h-32 w-auto mb-4" alt="Logo">
                <p class="text-black font-extrabold text-3xl text-center">{{ $kontrolInformasi->ket_touchscreen }} </p>
            </div>

            <!-- Service Buttons -->
            @if(count($layanan) > 3)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($layanan as $item)
<button wire:click="generateNomorAntrian({{ $item->id_pelayanan }})" 
        class="w-full text-left transform transition-transform duration-200 hover:scale-105 active:scale-95"
        wire:loading.attr="disabled">
    <div class="flex items-center bg-white rounded-full shadow-xl px-6 py-8 h-48">
        <div class="flex items-center justify-center w-28 h-28 sm:w-32 sm:h-32 lg:w-40 lg:h-40 rounded-full text-white font-bold text-7xl mr-10 lg:mr-12" 
             style="background-color: {{ $websiteData->tertiary_color }}">
            {{ $item->kode_pelayanan }}
        </div>
        <div class="flex flex-col">
            <span class="text-black text-3xl sm:text-4xl lg:text-5xl font-extrabold">{{ $item->nama_pelayanan }}</span>
            <span class="text-gray-600 font-bold text-2xl sm:text-xl lg:text-2xl mt-2">{{ $item->deskripsi }}</span>
        </div>
    </div>
    
    <!-- Menambahkan tampilan memproses -->
    <div wire:loading class="absolute inset-0 flex justify-center items-center bg-white bg-opacity-75">
        <span class="text-gray-600 text-xl">Memproses...</span>
    </div>
</button>

                    @endforeach
                </div>
            @else
                <div class="space-y-6">
                    @foreach ($layanan as $item)
                        <button wire:click="generateNomorAntrian({{ $item->id_pelayanan }})" 
        class="w-full text-left transform transition-transform duration-200 hover:scale-105 active:scale-95"
        wire:loading.attr="disabled">
    <div class="flex items-center bg-white rounded-full shadow-xl px-6 py-8 h-48">
        <div class="flex items-center justify-center w-28 h-28 sm:w-32 sm:h-32 lg:w-40 lg:h-40 rounded-full text-white font-bold text-7xl mr-10 lg:mr-12" 
             style="background-color: {{ $websiteData->tertiary_color }}">
            {{ $item->kode_pelayanan }}
        </div>
        <div class="flex flex-col">
            <span class="text-black text-3xl sm:text-4xl lg:text-5xl font-extrabold">{{ $item->nama_pelayanan }}</span>
            <span class="text-gray-600 font-bold text-2xl sm:text-xl lg:text-2xl mt-2">{{ $item->deskripsi }}</span>
        </div>
    </div>
    
    <!-- Menambahkan tampilan memproses -->
    <div wire:loading class="absolute inset-0 flex justify-center items-center bg-white bg-opacity-75">
        <span class="text-gray-600 text-xl">Memproses...</span>
    </div>
</button>

                    @endforeach
                </div>
            @endif

        </div>
    </main>

    <!-- footer with marquee -->
    <footer class="py-2" style="background-color: {{ $websiteData->secondary_color }}">
        <marquee behavior="scroll" direction="left" class="text-black font-extrabold text-2xl" >
            {{ $kontrolInformasi->pesan_touchscreen }}
        </marquee>
    </footer>
</div>
