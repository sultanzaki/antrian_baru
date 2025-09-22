<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\NomorAntrian;
use App\Models\PelayananAktif;
use App\Models\LoketPelayanan;
use App\Models\UserLoketPelayanan;
use App\Models\RiwayatAntrian;
use Illuminate\Support\Facades\Log;
use Livewire\Attributes\On;
use Carbon\Carbon;

class CardLoket extends Component
{
    public $sisaAntrian;
    public $antrianDilayani;

    public function refreshSisaAntrian()
    {
        $userLoketPelayanan = UserLoketPelayanan::where('id_user', auth()->user()->id)
            ->with('loketPelayanan')
            ->first();
        
        if ($userLoketPelayanan && $userLoketPelayanan->loketPelayanan) {
            $idPelayanan = $userLoketPelayanan->loketPelayanan->id_pelayanan;
            $this->sisaAntrian = NomorAntrian::where('id_pelayanan', $idPelayanan)
                ->where('status', 0)
                ->whereDate('created_at', Carbon::today())
                ->count();
        } else {
            $this->sisaAntrian = 0;
        }

        $this->dispatch('refreshSisaAntrian');
    }

    #[On('refreshAntrianDilayani')]
    public function refreshAntrianDilayani()
    {
        $userLoketPelayanan = UserLoketPelayanan::where('id_user', auth()->user()->id)
            ->with('loketPelayanan')
            ->first();
        
        if ($userLoketPelayanan && $userLoketPelayanan->loketPelayanan) {
            $antrianDilayani = PelayananAktif::where('id_loket', $userLoketPelayanan->loketPelayanan->id_loket)
                ->with('nomorAntrian')
                ->first();
            
            $this->antrianDilayani = $antrianDilayani ? $antrianDilayani->nomorAntrian->nomor_antrian : "-";
        } else {
            $this->antrianDilayani = "-";
        }

        $this->dispatch('refreshAntrianDilayani');
    }

    public function mount()
    {
        $this->refreshSisaAntrian();
        $this->refreshAntrianDilayani();
    }

    public function render()
    {
        $loket = UserLoketPelayanan::where('id_user', auth()->user()->id)
            ->with('loketPelayanan')
            ->first();
            
        return view('livewire.card-loket', [
            'loket' => $loket,
            'sisaAntrian' => $this->sisaAntrian,
            'antrianDilayani' => $this->antrianDilayani,
        ]);
    }
}
