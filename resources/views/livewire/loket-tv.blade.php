<div wire:poll.1000ms="refreshQueue">
    <style>
    @keyframes blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0; }
    }
    .animate-blink-text {
        animation: blink 0.5s ease-in-out infinite;
    }
    </style>
    @foreach($loketPelayanan as $loket)
        <div class="bg-white rounded-xl pr-4 flex justify-between items-center shadow-lg mb-4" 
            wire:key="{{ $loket->nama_loket }}">
            <div class="text-white font-extrabold rounded-xl px-6 pr-9 py-8 text-5xl w-72" style="background-color: {{ $websiteData->tertiary_color }}">
                {{ $loket->nama_loket }}
            </div>
            <div class="text-7xl font-extrabold">
                <span class="{{ isset($blinkingLokets[$loket->nama_loket]) ? 'animate-blink-text' : '' }}"
                    wire:poll.500ms="decrementBlinkCount">
                    {{ $queueData[$loket->nama_loket] ?? '-' }}
                </span>
            </div>
        </div>
    @endforeach
</div>