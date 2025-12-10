<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $hidden = ['created_at', 'updated_at'];
    
    protected $table = 'kelas';

    protected $fillable = [
        'kode',
        'nama_kelas',
        'kapasitas'
    ];
}
