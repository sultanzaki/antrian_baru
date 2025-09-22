<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Playlist;
use App\Models\Video;
use Livewire\Attributes\On;

class AddVideoToPlaylist extends Component
{
    public $selectedPlaylist;
    public $selectedVideo;

    public $videos;
    public $playlists;

    public function addVideoToPlaylist()
    {
        $this->validate([
            'selectedPlaylist' => 'required|exists:playlists,id',
            'selectedVideo' => 'required|exists:videos,id',
        ]);

        $playlist = Playlist::find($this->selectedPlaylist);
        
        // Hitung posisi terakhir di playlist
        $lastPosition = $playlist->videos()->count();

        try {
            $playlist->videos()->attach($this->selectedVideo, ['position' => $lastPosition + 1]);
            session()->flash('message', 'Video berhasil ditambahkan ke playlist.');
            $this->dispatch('refreshVideo');
        } catch (\Exception $e) {
            $this->addError('selectedVideo', 'Video sudah berada di dalam playlist.');
        }

        $this->reset(['selectedPlaylist', 'selectedVideo']);
    }

    #[On('refreshVideo')]
    public function refreshData()
    {
        $playlist = Playlist::all();
        $videos = Video::all();

        $this->playlists = $playlist;
        $this->videos = $videos;
    }

    public function mount()
    {
        $this->refreshData();
    }

    public function render()
    {
        $playlists = Playlist::all();
        $videos = Video::all();

        return view('livewire.add-video-to-playlist', [
            'playlists' => $playlists,
            'videos' => $videos,
        ]);
    }
}
