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
use App\Events\PanggilEvent;
use App\Models\WaktuPelayanan;
use Carbon\Carbon;

class ButtonLoket extends Component
{
    public $sisaAntrian;
    public $antrianDilayani;

    public function nextQueue($id_loket)
    {
        try {
            // Check if the Loket exists
            $loket = LoketPelayanan::where('id_loket', $id_loket)->first();
            if (!$loket) {
                session()->flash('error', 'Loket tidak ditemukan');
                return;
            }

            $pelayananAktif = PelayananAktif::where('id_loket', $id_loket)->first();
            if ($pelayananAktif) {
                session()->flash('error', 'Masih ada antrian yang sedang dilayani');
                return;
            }

            // Get the next queue number
            $queue = NomorAntrian::with('layanan')
                    ->where('id_pelayanan', $loket->id_pelayanan)
                    ->where('status', 0)
                    ->whereDate('created_at', Carbon::today())
                    ->orderBy('id_antrian', 'asc')
                    ->first();

            if ($queue) {
                $queue->status = 1;
                $queue->save();

                PelayananAktif::create([
                    'id_antrian' => $queue->id_antrian,
                    'id_loket' => $id_loket,
                ]);
                
                RiwayatAntrian::create([
                    'nama_loket' => $loket->nama_loket,
                    'nomor_antrian' => $queue->nomor_antrian,
                    'nama_layanan' => $queue->layanan->nama_pelayanan,
                ]);

                // Update waktu selesai pelayanan and total waktu
                $this->updateWaktuPelayanan($queue->id_antrian);

                // Trigger PanggilEvent
                $dataSerial = $queue->nomor_antrian . $id_loket;
                $this->triggerPanggilEvent($dataSerial);

                session()->flash('message', 'Antrian berhasil dipanggil');

                // Refresh sisa antrian and antrian dilayani
                $this->refreshSisaAntrian();
                $this->refreshAntrianDilayani();
                
            } else {
                session()->flash('error', 'Tidak ada antrian yang tersedia');
            }
        } catch (\Exception $e) {
            \Log::error('Error in nextQueue: ' . $e->getMessage());
            session()->flash('error', 'Terjadi kesalahan, silakan coba lagi');
        }

        activity()
        ->event('Loket')
        ->log('Panggil');

        $this->dispatch('refreshAntrianDilayani');
    }

    private function updateWaktuPelayanan($id_antrian)
    {
        $waktuPelayanan = WaktuPelayanan::where('id_antrian', $id_antrian)->first();
        if ($waktuPelayanan) {
            if ($waktuPelayanan->waktu_mulai) {
                $waktuPelayanan->waktu_selesai = now();
                $waktuMulai = Carbon::parse($waktuPelayanan->waktu_mulai);
                $waktuPelayanan->total_waktu = $waktuMulai->diffInSeconds(now());
                $waktuPelayanan->save();
            } else {
                \Log::error('Waktu mulai is null for id_antrian: ' . $id_antrian);
            }
        } else {
            \Log::error('WaktuPelayanan not found for id_antrian: ' . $id_antrian);
        }
    }

    public function triggerPanggilEvent($dataSerial)
    {
        try {
            event(new PanggilEvent($dataSerial));
        } catch (\Exception $e) {
            \Log::error('Error triggering PanggilEvent: ' . $e->getMessage());
            throw $e; // Re-throw the exception to be caught in the main try-catch block
        }
    }

    #[On('refreshSisaAntrian')]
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
    }

    public function finishQueue($id_loket)
    {
        try {
            $pelayananAktif = PelayananAktif::where('id_loket', $id_loket)
                ->first();

            if ($pelayananAktif) {
                $pelayananAktif->delete();
                session()->flash('message', 'Antrian selesai dilayani');
            } else {
                session()->flash('error', 'Tidak ada antrian yang sedang dilayani');
            }

            // Refresh sisa antrian and antrian dilayani
            $this->refreshSisaAntrian();
            $this->refreshAntrianDilayani();
        } catch (\Exception $e) {
            session()->flash('error', 'Terjadi kesalahan, silakan coba lagi');
        }

        activity()
        ->event('Loket')
        ->log('Selesai');
    }

    public function repeatQueue($id_loket)
    {
        // take pelayananaktif with nomorAntrian
        $pelayananAktif = PelayananAktif::where('id_loket', $id_loket)
            ->with('nomorAntrian')
            ->first();

        if (!$pelayananAktif) {
            session()->flash('error', 'Tidak ada antrian yang sedang dilayani');
            return;
        }

        $nomorAntrian = $pelayananAktif->nomorAntrian->nomor_antrian;
        $dataSerial = $nomorAntrian . $id_loket;

        try {
            event(new PanggilEvent($dataSerial));
        } catch (\Exception $e) {
            \Log::error('Error triggering PanggilEvent: ' . $e->getMessage());
            session()->flash('error', 'Terjadi kesalahan saat memicu event: ' . $e->getMessage());
            return; // or handle the error as appropriate
        }
        
        // Set status blinking
        $pelayananAktif->is_blinking = "aktif";
        $pelayananAktif->save();

        session()->flash('message', 'Antrian dipanggil ulang');
        $this->refreshAntrianDilayani();
        $this->refreshSisaAntrian();

        activity()
        ->event('Loket')
        ->log('Ulang');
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

        return view('livewire.button-loket', [
            'loket' => $loket,
            'sisaAntrian' => $this->sisaAntrian,
            'antrianDilayani' => $this->antrianDilayani,
        ]);
    }
}
