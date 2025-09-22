<div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Loket Name Card -->
        <div class="bg-white shadow-md rounded-xl py-2 px-6 border-l-4 border-blue-500">
            <h2 class="text-lg font-semibold text-gray-600 mb-2">Loket</h2>
            <p class="text-3xl font-bold text-gray-800">{{ $loket->loketPelayanan->nama_loket }}</p>
        </div>

        <!-- Sisa Antrian Card -->
        <div>
            <div class="bg-white shadow-md rounded-xl py-2 px-6 border-l-4 border-yellow-500" wire:poll.2000ms="refreshSisaAntrian">
                <h2 class="text-lg font-semibold text-gray-600 mb-2">Sisa Antrian</h2>
                <p class="text-3xl font-bold text-gray-800">{{ $sisaAntrian ?? '0' }}</p>
            </div>
        </div>

        <!-- Antrian yang Sedang Dilayani Card -->
        <div>
            <div class="bg-white shadow-md rounded-xl py-2 px-6 border-l-4 border-green-500">
                <h2 class="text-lg font-semibold text-gray-600 mb-2">Antrian yang Sedang Dilayani</h2>
                <p class="text-3xl font-bold text-gray-800">{{ $antrianDilayani ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>
