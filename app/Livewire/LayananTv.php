<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\NomorAntrian;
use App\Models\Layanan;

class LayananTv extends Component
{
    public $layanan;
    public $previousLayanan = [];
    public $blinkingLayanan = [];

    public function refreshAllLayanan(): void
    {
        $this->previousLayanan = $this->layanan ?? [];
        
        $this->layanan = Layanan::select('layanan.*', 'nomor_antrian.nomor_antrian')
            ->leftJoin('nomor_antrian', function ($join) {
                $join->on('layanan.id_pelayanan', '=', 'nomor_antrian.id_pelayanan')
                    ->whereIn('nomor_antrian.id_antrian', function ($query) {
                        $query->selectRaw('MAX(id_antrian)')
                            ->from('nomor_antrian')
                            ->where('status', '1')
                            ->whereDate('created_at', '>=', today())
                            ->groupBy('id_pelayanan');
                    });
            })
            ->get()
            ->keyBy('id_pelayanan')
            ->toArray();

        foreach ($this->layanan as $id => $item) {
            if (!isset($this->previousLayanan[$id]) || 
                $this->previousLayanan[$id]['nomor_antrian'] !== $item['nomor_antrian']) {
                $this->blinkingLayanan[$id] = 10; // Start blinking for 10 times
            }
        }
    }

    public function decrementBlinkCount()
    {
        foreach ($this->blinkingLayanan as $id => $count) {
            if ($count > 0) {
                $this->blinkingLayanan[$id]--;
            } else {
                unset($this->blinkingLayanan[$id]);
            }
        }
    }

    public function mount(): void
    {
        $this->refreshAllLayanan();
    }

    public function render()
    {
        return view('livewire.layanan-tv');
    }
}