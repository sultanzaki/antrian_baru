<div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <h3 class="text-lg font-semibold mb-2">Tambah Video</h3>
            <!-- form upload video -->
            @livewire('video-form')
        </div>
        <div>
            <h3 class="text-lg font-semibold mb-2">Playlist Video</h3>
            <!-- form add video to playlist -->
            @livewire('add-video-to-playlist')
        </div>
        <div>
            <h3 class="text-lg font-semibold mb-2">Playlist Manager</h3>
            @livewire('playlist-manager')
        </div>
        <div>
            <h3 class="text-lg font-semibold mb-2">Video</h3>
            @livewire('video-table')
        </div>
    </div>
</div>
