<div>
<form wire:submit="addVideoToPlaylist">
        <div class="mb-4">
            <label for="playlist" class="block text-sm font-medium text-gray-700 mb-1">Pilih Playlist</label>
            <select id="playlist" wire:model.live="selectedPlaylist"
                class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                <option value="">-- Pilih Playlist --</option>
                @foreach($playlists as $playlist)
                    <option value="{{ $playlist->id }}">{{ $playlist->name }}</option>
                @endforeach
            </select>
            @error('selectedPlaylist') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <label for="video" class="block text-sm font-medium text-gray-700 mt-4 mb-1">Pilih Video</label>
            <select id="video" wire:model.live="selectedVideo" 
                class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md">
                <option value="">-- Pilih Video --</option>
                @foreach($videos as $video)
                    <option value="{{ $video->id }}">{{ $video->title }}</option>
                @endforeach
            </select>
            @error('selectedVideo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div class="text-right mt-4">
            <button type="submit" 
                    class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Simpan
            </button>
        </div>
    </form>
</div>
