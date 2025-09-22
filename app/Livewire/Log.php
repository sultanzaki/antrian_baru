<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;
// paginate livewire
use Livewire\WithPagination;

class Log extends Component
{   
    use WithPagination;

    public $activeTab = 'log_user';

    public $logs;

    public function showLogs($lines = 100)
    {
        $path = storage_path('logs/laravel.log');
        if (file_exists($path)) {
            // Baca sejumlah baris terakhir dari file log
            $logs = $this->tailCustom($path, $lines);
            $this->logs = $logs ?: 'Log file is empty.';
        } else {
            $this->logs = 'Log file not found.';
        }
    }

    private function tailCustom($filepath, $lines = 100, $adaptive = true)
    {
        $f = @fopen($filepath, "rb");
        if ($f === false) return false;
        
        fseek($f, -1, SEEK_END);
        if (fread($f, 1) != "\n") $lines -= 1;
        
        $output = '';
        $chunk = '';
        
        while (ftell($f) > 0 && $lines >= 0) {
            $seek = min(ftell($f), 4096);
            fseek($f, -$seek, SEEK_CUR);
            $output = ($chunk = fread($f, $seek)) . $output;
            fseek($f, -mb_strlen($chunk, '8bit'), SEEK_CUR);
            $lines -= substr_count($chunk, "\n");
        }
        
        fclose($f);
        
        // Split the output into lines and reverse the order
        $log_lines = explode("\n", trim($output));
        $log_lines = array_reverse($log_lines);
        
        // Take only the number of lines we want
        $log_lines = array_slice($log_lines, 0, $lines);
        
        return implode("\n", $log_lines);
    }

    public function mount()
    {
        $this->showLogs();
    }

    public function changeTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function render()
    {
        return view('livewire.log', [
            'logs_user' => Activity::orderBy('created_at', 'desc')->paginate(10),
        ]);
    }
}
