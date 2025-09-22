<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KontrolInformasi extends Model
{
    use HasFactory;

    protected $table = 'website_information';

    protected $fillable = [
        'nama',
        'kota',
        'logo',
        'ket_touchscreen',
        'pesan_touchscreen',
        'pesan_tv',
        'primary_color',
        'secondary_color',
        'tertiary_color',
    ];
}
