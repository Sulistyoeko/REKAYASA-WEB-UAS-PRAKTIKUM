<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $hidden = ['created_at', 'updated_at'];
    
    protected $table = 'siswas';

    protected $fillable = [
        'nis',
        'nama',
        'umur',
        'kelas_id'
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}
