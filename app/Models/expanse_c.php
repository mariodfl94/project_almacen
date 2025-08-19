<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class expanse_c extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
         'date',
         'use',
         'destiny',
         'amount',
         'id_fuel',
         'id_user',
         'description'
        
     ];

     public function user(){
      return $this->hasOne(user::class,'id','id_user');
   
    }
      public function fuel(){
        return $this->hasOne(fuel::class,'id','id_fuel');
     
      }
    }
