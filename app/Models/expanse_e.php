<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class expanse_e extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
         'date',
         'use',
         'destiny',
         'amount',
         'id_explosive',
         'id_user',
         'description'
        
     ];
     public function user(){
        return $this->hasOne(user::class,'id','id_user');
     
      }
      public function explosive(){
        return $this->hasOne(explosive::class,'id','id_explosive');
     
      }
    
}
