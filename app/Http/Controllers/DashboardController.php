<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Spatie\Permission\Models\Role;


class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function statistik()
    {
        return view('statistik');
    }

    public function informasi()
    {
        return view('informasi');
    }

    public function layanan()
    {
        return view('layanan');
    }

    public function loket()
    {
        return view('loket');
    }

    public function log()
    {
        return view('log');
    }
    
}
