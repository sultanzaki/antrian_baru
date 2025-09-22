<div>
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
                    <svg class="fill-current h-6 w-6" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                        <title>Close</title>
                        <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                    </svg>
                </button>
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif
    <div class="mb-4">
        <label for="playlist" class="block text-sm font-medium text-gray-700 mb-2">Pilih Playlist</label>
        <select id="playlist" wire:model.live="selectedPlaylist" wire:change="loadVideos" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
            <option value="">-- Pilih Playlist --</option>
            @foreach($playlists as $playlist)
                <option value="{{ $playlist->id }}">{{ $playlist->name }}</option>
            @endforeach
        </select>
    </div>

    @if(!empty($videos))
        <div class="mt-4">
        <table class="min-w-full divide-y shadow-md sm:rounded-lg divide-gray-200 sm:table-fixed">
            <thead class="bg-gray-50 rounded-t-lg">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Judul</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Urutan Video</th>
                    <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @if (count($videos) === 0)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm hidden sm:table-cell text-center" colspan="3">Tidak ada video dalam playlist</td>
                    </tr>
                @endif
                @foreach ($videos as $video)
                    <tr class="hover:bg-gray-50 transition-colors duration-200 ease-in-out">
                        <td class="px-6 py-4 whitespace-nowrap text-sm hidden sm:table-cell">{{ $video['title'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm hidden sm:table-cell">
                            <input type="number" value="{{ $video['position'] }}" wire:change="updatePosition({{ $video['id'] }}, $event.target.value)" class="border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md ">
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <button wire:click="removeVideo({{ $video['id'] }})" class="text-red-600 hover:text-red-900">Hapus</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
    @else
        <div class="mt-4">
            <h3 class="text-lg font-medium">No videos in playlist</h3>
        </div>
    @endif
</div>
