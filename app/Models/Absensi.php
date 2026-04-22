<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $fillable = [
        'user_id',
        'hari',
        'tanggal',
        'asal_sekolah',
        'departemen',
        'lama_pkl',
        'lokasi',
        'email',
        'jam_datang',
        'status_datang',
        'jam_pulang',
        'status_pulang'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function absensis(){
    return $this->hasMany(Absensi::class);
}
}
