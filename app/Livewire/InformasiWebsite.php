<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\KontrolInformasi;

class InformasiWebsite extends Component
{
    public $nama;
    public $kota;
    public $keterangan_touchscreen;
    public $pesan_touchscreen;
    public $pesan_tv;

    public $kontrol_informasi;

    protected $rules = [
        'nama' => 'max:70',
        'kota' => 'max:70',
        'keterangan_touchscreen' => 'max:70',
        'pesan_touchscreen' => 'max:70',
        'pesan_tv' => 'max:70',
    ];

    protected $messages = [
        'nama.max' => 'Nama tidak boleh lebih dari 255 karakter.',
        'kota.max' => 'Kota tidak boleh lebih dari 255 karakter.',
        'keterangan_touchscreen.max' => 'Keterangan touchscreen tidak boleh lebih dari 255 karakter.',
        'pesan_touchscreen.max' => 'Pesan touchscreen tidak boleh lebih dari 255 karakter.',
        'pesan_tv.max' => 'Pesan TV tidak boleh lebih dari 255 karakter.',
    ];

    public function mount()
    {
        $this->kontrol_informasi = KontrolInformasi::first();
        $this->pesan_tv = $this->kontrol_informasi->pesan_tv;
    }

    public function updatePesan()
    {
        $this->validate();

        $this->kontrol_informasi->pesan_tv = $this->pesan_tv;
        $this->kontrol_informasi->save();

        $this->dispatch('refreshPesan');

        session()->flash('message', 'Pesan berhasil diperbarui.');
    }

    public function render()
    {
        return view('livewire.informasi-website');
    }
}
