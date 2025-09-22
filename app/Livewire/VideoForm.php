<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Video;

class VideoForm extends Component
{
    use WithFileUploads;

    public $title;
    public $description;
    public $video;

    protected $rules = [
        'title' => 'required|string',
        'description' => 'required|string',
        'video' => 'required|mimes:mp4',
    ];

    protected $messages = [
        'title.required' => 'Judul harus diisi.',
        'description.required' => 'Deskripsi harus diisi.',
        'video.required' => 'Video harus diisi.',
        'video.mimes' => 'Video harus berformat mp4.',
        'video.max' => 'Video maksimal 100 MB.',
    ];
    public function saveVideo()
    {
        $this->validate();

        $path = $this->video->store('videos', 'public');

        Video::create([
            'title' => $this->title,
            'description' => $this->description,
            'url' => $path,
        ]);

        session()->flash('message', 'Video berhasil diupload.');

        $this->dispatch('refreshVideo');

        $this->reset(['title', 'description', 'video']);
    }

    public function render()
    {
        return view('livewire.video-form');
    }
}
