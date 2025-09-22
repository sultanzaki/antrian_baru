<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Layanan;

class EditLayanan extends Component
{
    public $layanan;
    public $kode_pelayanan;
    public $id_pelayanan;
    public $nama_pelayanan;
    public $deskripsi;
    public $status;

    // CREATE VARIABLE
    public $newKodePelayanan;
    public $newNamaPelayanan;
    public $newDeskripsi;
    public $newStatus;

    public $modalOpen = false;

    public function createLayanan()
    {
        $this->validate([
            'newKodePelayanan' => 'required',
            'newNamaPelayanan' => 'required',
            'newDeskripsi' => 'required',
            'newStatus' => 'required',
        ]);

        Layanan::create([
            'kode_pelayanan' => $this->newKodePelayanan,
            'nama_pelayanan' => $this->newNamaPelayanan,
            'deskripsi' => $this->newDeskripsi,
            'status' => $this->newStatus,
        ]);

        session()->flash('message', 'Layanan berhasil ditambahkan.');
        $this->reset(); 
    }

    public function editLayanan($id_pelayanan)
    {
        $this->layanan = Layanan::find($id_pelayanan);
        $this->kode_pelayanan = $this->layanan->kode_pelayanan;
        $this->nama_pelayanan = $this->layanan->nama_pelayanan;
        $this->status = $this->layanan->status;
        $this->modalOpen = true;
    }

    public function updateLayanan()
    {
        $this->validate([
            'kode_pelayanan' => 'required',
            'nama_pelayanan' => 'required',
            'status' => 'required',
        ]);

        $this->layanan->kode_pelayanan = $this->kode_pelayanan;
        $this->layanan->nama_pelayanan = $this->nama_pelayanan;
        $this->layanan->status = $this->status;
        $this->layanan->save();

        session()->flash('message', 'Layanan berhasil diperbarui.');
        $this->modalOpen = false;
        $this->reset(); 
    }

    public function render()
    {
        $layanan = Layanan::all();
        return view('livewire.edit-layanan', ['layanans' => $layanan]);
    }
}
