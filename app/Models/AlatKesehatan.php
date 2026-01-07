<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlatKesehatan extends Model
{
    use HasFactory;

    protected $table = 'alat_kesehatan';

    protected $fillable = [
        'nama_barang',
        'merek_barang',
        'foto'
    ];
}
