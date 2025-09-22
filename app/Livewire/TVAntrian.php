<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\{RiwayatAntrian, LoketPelayanan, Playlist, Layanan, Video, KontrolFitur, KontrolInformasi, NomorAntrian};
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Cache;

class TVAntrian extends Component
{
    public string $playlistId = '1';
    public Playlist $playlist;
    public $videos;
    public string $time;
    public string $date;
    public ?string $lastUpdate = null;
    public $feature;
    public ?string $pesan = null;

    #[On('refreshVideo')]
    #[On('refreshFeature')]
    #[On('refreshPesan')]
    public function handleRefresh($event)
    {
        match ($event->name) {
            'refreshVideo' => $this->refreshVideo(),
            'refreshFeature' => $this->isFeatureActive($event->data['feature']),
            'refreshPesan' => $this->refreshPesan(),

            default => null,
        };
    }

    public function mount()
    {
        $this->initializeData();
    }

    public function initializeData(): void
    {
        $this->refreshVideo();
        $this->updateDateTime();
        $this->refreshPesan();
    }

    public function updateDateTime(): void
    {
        $now = now('Asia/Jakarta');
        $this->time = $now->format('H:i');
    }

    public function refreshVideo(): void
    {
        // Cache playlist data for 1 hour
        $this->playlist = Cache::remember("playlist_{$this->playlistId}", 60 * 60, function () {
            return Playlist::findOrFail($this->playlistId);
        });

        // Cache videos data for 1 hour
        $this->videos = Cache::remember("playlist_videos_{$this->playlistId}", 60 * 60, function () {
            return Video::select('videos.*', 'playlist_video.position')
                ->join('playlist_video', 'videos.id', '=', 'playlist_video.video_id')
                ->where('playlist_video.playlist_id', $this->playlistId)
                ->orderBy('playlist_video.position')
                ->get();
        });
    }

    public function isFeatureActive(string $feature): bool
    {
        $this->feature = KontrolFitur::where('kode_fitur', $feature)->first();
        return $this->feature && $this->feature->status === 'aktif';
    }

    #[On('refreshPesan')]
    public function refreshPesan(): void
    {
        $kontrolInformasi = KontrolInformasi::first();
        $this->pesan = $kontrolInformasi?->pesan;
    }

    public function render()
    {
        Carbon::setLocale('id'); // Atur locale menjadi bahasa Indonesia

        $currentDate = Carbon::now()->translatedFormat('l, d F Y'); // Format tanggal dengan nama hari dalam bahasa Indonesia
        return view('livewire.t-v-antrian', [
            'kontrolInformasi' => KontrolInformasi::first(),
            'currentDate' => $currentDate,
        ]);
    }
}
