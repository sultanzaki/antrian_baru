<div>
    <style>
    @keyframes blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0; }
    }

    .animate-blink-text {
        animation: blink 0.5s ease-in-out infinite;
    }
    </style>

    <div class="grid grid-cols-2 gap-4" wire:poll.1000ms="refreshAllLayanan">
        @foreach ($layanan as $id => $item)
            <div class="rounded-xl shadow-lg" style="background-color: {{ $websiteData->tertiary_color }}">
                <h3 class="text-2xl font-bold mb-2 pt-1 px-2 text-center text-white">{{ $item['nama_pelayanan'] ?? '-' }}</h3>
                <div class="bg-white rounded-xl p-4">
                    <p class="text-6xl font-extrabold text-center {{ isset($blinkingLayanan[$id]) ? 'animate-blink-text' : '' }}"
                       wire:poll.500ms="decrementBlinkCount">
                        {{ $item['nomor_antrian'] ?? '-' }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>
</div>