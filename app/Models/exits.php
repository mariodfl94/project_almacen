<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class exits extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
         'date',
         'amount',
         'destiny',
         'id_area',
         'id_volqueta',
         'description'
        
     ];

     public function dumpdrunks(){
        return $this->hasOne(dumpdrunk::class,'id','id_volqueta');
     
      }

      public function store(){
        return $this->hasOne(store::class,'id','id_almacen');
     
      }
      public function area(){
        return $this->hasOne(area::class,'id','id_area');
     
      }
}
