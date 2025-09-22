<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\NomorAntrian;
use App\Models\WaktuPelayanan;
use App\Models\Layanan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Statistik extends Component
{
    public $totalNomorAntrian;
    public $totalNomorAntrianTeller;
    public $totalNomorAntrianCS;
    public $rataRataWaktuPelayanan;
    public $antrianPerJam;
    public $waktuTungguPerJam;
    public $waktuTungguPerLayanan;
    public $antrianPerLayanan;
    public $layanan;
    public $selectedDate;
    public $dailyStats;

    public function mount()
    {
        $this->selectedDate = now()->toDateString();
        $this->updateStatistics();
        $this->updateDailyStats();
    }

    public function updatedSelectedDate()
    {
        if (Carbon::parse($this->selectedDate)->isFuture()) {
            $this->selectedDate = now()->toDateString();  // Set ke hari ini jika pengguna memilih tanggal di masa depan
        }
        $this->updateStatistics();
    }

    private function updateStatistics()
    {
        $selectedDate = Carbon::parse($this->selectedDate);

        $this->totalNomorAntrian = NomorAntrian::whereDate('created_at', $selectedDate)->count();
        $this->totalNomorAntrianTeller = NomorAntrian::where('id_pelayanan', 1)->whereDate('created_at', $selectedDate)->count();
        $this->totalNomorAntrianCS = NomorAntrian::where('id_pelayanan', 2)->whereDate('created_at', $selectedDate)->count();
        $this->rataRataWaktuPelayanan = round(WaktuPelayanan::whereDate('created_at', $selectedDate)->avg('total_waktu') / 60, 2);

        $this->antrianPerJam = NomorAntrian::selectRaw('HOUR(created_at) as hour, id_pelayanan, COUNT(*) as count')
            ->whereDate('created_at', $selectedDate)
            ->where('status', 1)
            ->groupBy('hour', 'id_pelayanan')
            ->get()
            ->groupBy('hour')
            ->map(function ($hourGroup) {
                return $hourGroup->pluck('count', 'id_pelayanan');
            })
            ->toArray();
    
        $this->layanan = Layanan::all();

        $this->waktuTungguPerJam = WaktuPelayanan::selectRaw('HOUR(waktu_mulai) as hour, AVG(TIMESTAMPDIFF(MINUTE, waktu_mulai, waktu_selesai)) as avg_wait_time')
            ->whereDate('waktu_mulai', $selectedDate)
            ->groupBy('hour')
            ->pluck('avg_wait_time', 'hour')
            ->toArray();

        $this->antrianPerLayanan = NomorAntrian::selectRaw('layanan.nama_pelayanan, COUNT(nomor_antrian) as count')
            ->join('layanan', 'nomor_antrian.id_pelayanan', '=', 'layanan.id_pelayanan')
            ->whereDate('nomor_antrian.created_at', $selectedDate)
            ->where('nomor_antrian.status', 1)
            ->groupBy('layanan.nama_pelayanan')
            ->pluck('count', 'nama_pelayanan')
            ->toArray();

        $this->waktuTungguPerLayanan = WaktuPelayanan::selectRaw('layanan.nama_pelayanan, AVG(TIMESTAMPDIFF(MINUTE, waktu_mulai, waktu_selesai)) as avg_wait_time')
            ->join('nomor_antrian', 'waktu_pelayanan.id_antrian', '=', 'nomor_antrian.id_antrian')
            ->join('layanan', 'nomor_antrian.id_pelayanan', '=', 'layanan.id_pelayanan')
            ->whereDate('waktu_pelayanan.waktu_mulai', $selectedDate)
            ->groupBy('layanan.id_pelayanan', 'layanan.nama_pelayanan')
            ->pluck('avg_wait_time', 'nama_pelayanan')
            ->toArray();
    }

    private function updateDailyStats()
    {
        $this->dailyStats = DB::table('nomor_antrian')
            ->select(DB::raw('DATE(nomor_antrian.created_at) as date'),
                DB::raw('COUNT(*) as total_antrian'),
                DB::raw('SUM(CASE WHEN nomor_antrian.id_pelayanan = 1 THEN 1 ELSE 0 END) as total_teller'),
                DB::raw('SUM(CASE WHEN nomor_antrian.id_pelayanan = 2 THEN 1 ELSE 0 END) as total_cs'))
            ->leftJoin('waktu_pelayanan', 'nomor_antrian.id_antrian', '=', 'waktu_pelayanan.id_antrian')
            ->groupBy(DB::raw('DATE(nomor_antrian.created_at)'))
            ->orderBy(DB::raw('DATE(nomor_antrian.created_at)'), 'desc')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                $averageServiceTime = WaktuPelayanan::whereDate('created_at', $item->date)
                    ->avg(DB::raw('TIMESTAMPDIFF(MINUTE, waktu_mulai, waktu_selesai)'));
                $item->rata_rata_waktu_pelayanan = round($averageServiceTime, 2);
                return $item;
            });
    }

    public function render()
    {
        return view('livewire.statistik', [
            'totalNomorAntrian' => $this->totalNomorAntrian,
            'totalNomorAntrianTeller' => $this->totalNomorAntrianTeller,
            'totalNomorAntrianCS' => $this->totalNomorAntrianCS,
            'rataRataWaktuPelayanan' => $this->rataRataWaktuPelayanan,
            'antrianPerJam' => $this->antrianPerJam,
            'waktuTungguPerJam' => $this->waktuTungguPerJam,
            'antrianPerLayanan' => $this->antrianPerLayanan,
            'layanan' => $this->layanan,
            'waktuTungguPerLayanan' => $this->waktuTungguPerLayanan,
            'dailyStats' => $this->dailyStats,
        ]);
    }
}