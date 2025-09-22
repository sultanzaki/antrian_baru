<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\PelayananAktif;
use App\Models\LoketPelayanan;
use Carbon\Carbon;

class LoketTv extends Component
{
    public $queueData = [];
    public $blinkingLokets = [];

    public function refreshQueue()
    {
        $pelayananAktif = PelayananAktif::with('nomorAntrian', 'loketPelayanan')
                        ->whereDate('created_at', Carbon::now()) // Ganti 'created_at' dengan kolom tanggal yang sesuai
                        ->get();
        
        foreach ($pelayananAktif as $pelayanan) {
            $this->queueData[$pelayanan->loketPelayanan->nama_loket] = $pelayanan->nomorAntrian->nomor_antrian;
            
            if ($pelayanan->is_blinking == "aktif") {
                $this->blinkingLokets[$pelayanan->loketPelayanan->nama_loket] = 10; // Start blinking for 10 times
                // Reset blinking status
                $pelayanan->is_blinking = "nonaktif";
                $pelayanan->save();
            }
        }
    }

    public function decrementBlinkCount()
    {
        foreach ($this->blinkingLokets as $loket => $count) {
            if ($count > 0) {
                $this->blinkingLokets[$loket]--;
            } else {
                unset($this->blinkingLokets[$loket]);
            }
        }
    }

    public function render()
    {
        return view('livewire.loket-tv', [
            'loketPelayanan' => LoketPelayanan::all(),
        ]);
    }
}