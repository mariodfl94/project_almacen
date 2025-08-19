<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class entry extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
         'date',
         'amount',
         'id_mineral',
         'id_area',
         'observaciones',
     ];

     public function mineral(){
        return $this->hasOne(mineral::class,'id','id_mineral');
     
      }

      public function area(){
        return $this->hasOne(area::class,'id','id_area');
     
      }
}
