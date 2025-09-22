<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\KontrolInformasi;
use Illuminate\Support\Facades\Gate;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Informasi extends Component
{
    use WithFileUploads;

    public $nama;
    public $kota;
    public $logo;
    public $ket_touchscreen;
    public $pesan_touchscreen;
    public $pesan_tv;
    public $newLogo;
    public $logoUrl;
    public $primary_color;
    public $secondary_color;
    public $tertiary_color;

    protected $rules = [
        'nama' => 'required|string|max:255',
        'kota' => 'required|string|max:255',
        'ket_touchscreen' => 'required|string|max:255',
        'pesan_touchscreen' => 'required|string',
        'pesan_tv' => 'required|string',
        'newLogo' => 'nullable|image|max:10240', // max 1MB
    ];

    protected $messages = [
        'nama.required' => 'Nama tidak boleh kosong.',
        'nama.max' => 'Nama tidak boleh lebih dari 255 karakter.',
        'kota.required' => 'Kota tidak boleh kosong.',
        'kota.max' => 'Kota tidak boleh lebih dari 255 karakter.',
        'ket_touchscreen.required' => 'Keterangan touchscreen tidak boleh kosong.',
        'ket_touchscreen.max' => 'Keterangan touchscreen tidak boleh lebih dari 255 karakter.',
        'pesan_touchscreen.required' => 'Pesan touchscreen tidak boleh kosong.',
        'pesan_tv.required' => 'Pesan TV tidak boleh kosong.',
        'newLogo.image' => 'Logo harus berupa gambar.',
        'newLogo.max' => 'Logo tidak boleh lebih dari 1MB.',
    ];

    public function mount()
    {
        if (!Gate::allows('super-admin-only')) {
            abort(403, 'Unauthorized');
        }
        
        $kontrol_informasi = KontrolInformasi::first();

        if ($kontrol_informasi) {
            $this->nama = $kontrol_informasi->nama;
            $this->kota = $kontrol_informasi->kota;
            $this->logo = $kontrol_informasi->logo;
            $this->ket_touchscreen = $kontrol_informasi->ket_touchscreen;
            $this->pesan_touchscreen = $kontrol_informasi->pesan_touchscreen;
            $this->pesan_tv = $kontrol_informasi->pesan_tv;
            $this->logoUrl = asset('storage/bjb.png');
            $this->primary_color = $kontrol_informasi->primary_color;
            $this->secondary_color = $kontrol_informasi->secondary_color;
            $this->tertiary_color = $kontrol_informasi->tertiary_color;

        }
    }

    public function updateAll()
    {
        $this->validate();

        $kontrol_informasi = KontrolInformasi::first();
        $kontrol_informasi->nama = $this->nama;
        $kontrol_informasi->kota = $this->kota;
        $kontrol_informasi->ket_touchscreen = $this->ket_touchscreen;
        $kontrol_informasi->pesan_touchscreen = $this->pesan_touchscreen;
        $kontrol_informasi->pesan_tv = $this->pesan_tv;
        $kontrol_informasi->primary_color = $this->primary_color;
        $kontrol_informasi->secondary_color = $this->secondary_color;
        $kontrol_informasi->tertiary_color = $this->tertiary_color;

        if ($this->newLogo) {
            $this->newLogo->storeAs('public', 'bjb.png');
            $kontrol_informasi->logo = 'bjb.png';
            $this->logoUrl = asset('storage/bjb.png') . '?v=' . time();
        }

        $kontrol_informasi->save();

        $this->dispatch('refreshPesan');
        session()->flash('message', 'Informasi berhasil diperbarui.');
    }

    public function render()
    {
        return view('livewire.informasi');
    }
}