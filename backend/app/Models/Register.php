<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Register extends Model
{
     protected $table = 'registers';
     protected $fillable = [
        'nama',
        'email',
        'umur',
        'note',
        'jadwal_id',
        'status'
    ];

    public function jadwals() {
        return $this->belongsTo(Jadwal::class);
    } 
}
