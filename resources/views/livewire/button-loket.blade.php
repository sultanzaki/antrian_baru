<div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Tombol Ulangi -->
        <button wire:click="repeatQueue({{ $loket->id_loket }})" 
                class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-6 px-4 rounded-xl shadow-md transition duration-300 ease-in-out transform hover:-translate-y-1 hover:scale-105 text-2xl flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0 disabled:hover:scale-100"
                wire:loading.attr="disabled"
                wire:target="repeatQueue"
                {{ $antrianDilayani === '-' ? 'disabled' : '' }}>
            <span wire:loading.remove wire:target="repeatQueue">Ulangi</span>
            <span wire:loading wire:target="repeatQueue">Memproses...</span>
        </button>

        <!-- Tombol Selesai -->
        <button wire:click="finishQueue({{ $loket->id_loket }})" 
                class="bg-green-500 hover:bg-green-600 text-white font-bold py-6 px-4 rounded-xl shadow-md transition duration-300 ease-in-out transform hover:-translate-y-1 hover:scale-105 text-2xl flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0 disabled:hover:scale-100"
                wire:loading.attr="disabled"
                wire:target="finishQueue"
                {{ $antrianDilayani === '-' ? 'disabled' : '' }}>
            <span wire:loading.remove wire:target="finishQueue">Selesai</span>
            <span wire:loading wire:target="finishQueue">Memproses...</span>
        </button>

        <!-- Tombol Panggil -->
        <button wire:click="nextQueue({{ $loket->id_loket }})" 
                class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-6 px-4 rounded-xl shadow-md transition duration-300 ease-in-out transform hover:-translate-y-1 hover:scale-105 text-2xl flex items-center justify-center disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0 disabled:hover:scale-100"
                wire:loading.attr="disabled"
                wire:target="nextQueue"
                {{ $antrianDilayani !== '-' || $sisaAntrian === 0 ? 'disabled' : '' }}>
            <span wire:loading.remove wire:target="nextQueue">Panggil</span>
            <span wire:loading wire:target="nextQueue">Memproses...</span>
        </button>
    </div>
</div>
