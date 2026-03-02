<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
   protected $table = 'jadwals';
   protected $fillable = [
       'language',
       'day',
       'time',
       'level',
       'max',
   ];

   public function registers(){
      return $this->hasMany(Register::class);
   }
}
