<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\NomorAntrian;
use App\Models\Layanan;
use App\Models\WaktuPelayanan;
use App\Models\KontrolInformasi;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class TouchsreenAntrian extends Component
{
    public $layanan;

    public function mount()
    {
        $this->refreshLayanan();
    }

    public function render()
    {
        $layanan = Layanan::where('status', 'aktif')->get();
        $kontrolInformasi = KontrolInformasi::first();
        return view('livewire.touchsreen-antrian', [
            'layanan' => $layanan,
            'kontrolInformasi' => $kontrolInformasi,
        ]);
    }

    public function sendData($data)
    {
        try {
            Log::info("Emitting event with data: " . $data);
            $this->dispatch('send-serial-data', ['data' => $data]);
            Log::info("Event emitted");
        } catch (\Exception $e) {
            $this->handleException($e, 'Error in sendData');
        }
    }

    public function generateNomorAntrian($id_pelayanan)
    {
        try {
            $layanan = $this->getLayanan($id_pelayanan);
            $nomor_antrian = $this->generateUniqueNomorAntrian($id_pelayanan, $layanan->kode_pelayanan);
            $newQueue = $this->createNomorAntrian($id_pelayanan, $nomor_antrian);
            $this->createWaktuPelayanan($newQueue->id_antrian);
            $this->dispatch('refreshSisaAntrian');
            $this->dispatch('send-serial-data', ['nomor_antrian' => $nomor_antrian]);
        } catch (\Exception $e) {
            $this->handleException($e, 'Error in generateNomorAntrian');
        }

        activity()
        ->event('Touchscreen')
        ->log('Generate');
    }

    public function refreshLayanan()
    {
        $this->layanan = Layanan::where('status', 'aktif')->get();
    }

    public function getLayanan($id_pelayanan)
    {
        $layanan = Layanan::find($id_pelayanan);
        if (!$layanan) {
            throw new ModelNotFoundException("Layanan with ID {$id_pelayanan} not found");
        }
        return $layanan;
    }

    public function generateUniqueNomorAntrian($id_pelayanan, $kode_layanan)
    {
        $lastQueue = NomorAntrian::where('id_pelayanan', $id_pelayanan)
            ->whereDate('created_at', Carbon::today())
            ->latest('nomor_antrian')
            ->first();

        if (!$lastQueue) {
            return $kode_layanan . '001';
        }

        $last_number = intval(substr($lastQueue->nomor_antrian, -3));
        $new_number = $last_number + 1;
        return $kode_layanan . str_pad($new_number, 3, '0', STR_PAD_LEFT);
    }

    public function createNomorAntrian($id_pelayanan, $nomor_antrian)
    {
        return NomorAntrian::create([
            'id_pelayanan' => $id_pelayanan,
            'nomor_antrian' => $nomor_antrian,
            'status' => 0,
        ]);
    }

    public function createWaktuPelayanan($id_antrian)
    {
        WaktuPelayanan::create([
            'id_antrian' => $id_antrian,
            'waktu_mulai' => Carbon::now(),
        ]);
    }

    public function handleException(\Exception $e, $context)
    {
        Log::error("{$context}: " . $e->getMessage());
        $this->dispatch('error', ['message' => 'Terjadi kesalahan. Silakan coba lagi.']);
    }
}