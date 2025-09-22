<div>
    <form wire:submit="saveVideo">
        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul</label>
            <input type="text" wire:model.live="title" id="title" name="title" 
                class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md" />
            @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <!-- description -->
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea wire:model.live="description" id="description" name="description" rows="3" 
                class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md"></textarea>
            @error('description') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div
        x-data="{ uploading: false, progress: 0 }"
        x-on:livewire-upload-start="uploading = true"
        x-on:livewire-upload-finish="uploading = false"
        x-on:livewire-upload-cancel="uploading = false"
        x-on:livewire-upload-error="uploading = false"
        x-on:livewire-upload-progress="progress = $event.detail.progress"
        >
            <div class="mb-4">
                <label for="video" class="block text-sm font-medium text-gray-700 mb-1">Video</label>
                <input type="file" wire:model.live="video" id="video" name="video" 
                    class="block w-full px-4 py-3 rounded-md bg-gray-50 border-transparent focus:border-blue-500 focus:bg-white focus:ring-0 transition duration-200 ease-in-out shadow-sm hover:shadow-md" />
                    <div wire:loading wire:target="video">Uploading...</div>
                    @error('video') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    <span class="text-gray-500 text-xs">Ukuran video maksimal 15MB dengan format .MP4</span>
            </div>
            <div x-show="uploading">
                <progress max="100" x-bind:value="progress"></progress>
            </div>
        </div>
        
        <div class="text-right">
            <button type="submit" 
                    class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Simpan
            </button>
        </div>
    </form>
</div>
