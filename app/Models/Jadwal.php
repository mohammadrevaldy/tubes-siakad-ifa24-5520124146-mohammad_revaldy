<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $fillable = [

        'dosen_id',
        'matakuliah_id',
        'hari',
        'jam',
        'kelas'

    ];

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }

    public function matakuliah()
    {
        return $this->belongsTo(Matakuliah::class);
    }

    public function krs()
    {
        return $this->hasMany(Krs::class);
    }
}