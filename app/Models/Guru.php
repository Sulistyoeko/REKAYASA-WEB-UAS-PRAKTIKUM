<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    protected $hidden = ['created_at', 'updated_at'];
    
    protected $table = 'gurus';

    protected $fillable = [
        'nidn',
        'nama',
        'mata_pelajaran'
    ];
}
