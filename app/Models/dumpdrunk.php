<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class dumpdrunk extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
         'plate',
         'brand',
         'color',
         'model',
         'capacity',
         'id_chofer'
       
     ];

     public function driver(){
        return $this->hasOne(driver::class,'id','id_chofer');
       }
}
