<div class="min-h-screen flex flex-col" style="background-color: {{ $websiteData->primary_color }}">
    <!-- Header -->
    <div class="rounded-xl p-4 m-4 flex justify-between items-center shadow-lg" style="background-color: {{ $websiteData->secondary_color }}">
        <div class="flex items-center">
            <img src="{{ asset('storage/bjb.png') }}" alt="Logo" class="h-full w-16 mr-2">
            <div>
                <h1 class="text-2xl font-extrabold uppercase">{{ $kontrolInformasi->nama }}</h1>
                <h2 class="text-lg font-medium uppercase">{{ $kontrolInformasi->kota }}</h2>
            </div>
        </div>
        <div class="text-right">
        <p class="text-xl font-bold">{{ $currentDate }}</p>
        <p id="clock" class="text-3xl font-extrabold ml-10" wire:ignore>09:56</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-grow flex m-4 mt-1 space-x-4">
        <!-- Left Column: Video and Layanan -->
        <div class="flex-grow flex flex-col space-y-4">
            <!-- Video Placeholder -->
            @if ($playlist && count($videos) > 0)
                <div class="relative w-full pt-[56.25%] bg-black rounded-md">
                    <video id="videoPlayer" class="absolute top-0 left-0 w-full h-full transition-opacity duration-500 ease-in-out fade-in rounded-md" autoplay muted>
                        <source src="{{ asset('storage/' . $videos[0]->url) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        var videos = @json($videos->pluck('url'));
                        var currentVideo = 0;
                        var videoPlayer = document.getElementById('videoPlayer');
                        var videoSource = videoPlayer.querySelector('source');

                        function fadeToNextVideo() {
                            videoPlayer.classList.remove('fade-in');
                            videoPlayer.classList.add('fade-out');

                            setTimeout(function() {
                                currentVideo++;
                                if (currentVideo >= videos.length) {
                                    currentVideo = 0; // Loop back to the first video
                                }
                                videoSource.src = "{{ asset('storage') }}/" + videos[currentVideo];
                                videoPlayer.load();

                                videoPlayer.classList.remove('fade-out');
                                videoPlayer.classList.add('fade-in');
                                videoPlayer.play();
                            }, 500); // This should match the transition duration in CSS
                        }

                        videoPlayer.addEventListener('ended', fadeToNextVideo);
                    });
                </script>
            @else
                <p>No videos found in this playlist.</p>
            @endif

            <!-- Layanan -->
            @if($this->isFeatureActive('layanan'))
                <livewire:layanan-tv />
            @endif
            <!-- End Layanan -->
        </div>

        <div class="w-1/2">
            @if($this->isFeatureActive('loket'))
                <livewire:loket-tv />
            @endif
        </div>
    </div>

    <!-- Footer -->
    <div class="px-4 py-1 flex justify-between items-center bg-blue-600">
        <marquee><p class="text-2xl font-extrabold text-white">{{ $kontrolInformasi->pesan_tv }}</p></marquee>
    </div>

    <script>
        function updateClock() {
            const clockElement = document.getElementById('clock');
            const now = new Date();
            const hours = now.getHours().toString().padStart(2, '0');
            const minutes = now.getMinutes().toString().padStart(2, '0');
            const seconds = now.getSeconds().toString().padStart(2, '0');
            clockElement.textContent = `${hours}:${minutes}:${seconds}`;
        }

        // Update the clock immediately, then every second
        updateClock();
        setInterval(updateClock, 1000);
    </script>
</div>
