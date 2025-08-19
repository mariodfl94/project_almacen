<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class deliverypul extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'date_ent',
         'time',
         'id_user',
         'id_article',
         'amount',
         
         'description'
       
     ];
    public function user(){
        return $this->hasOne(user::class,'id','id_user');
     
      }
      public function article(){
        return $this->hasOne(article::class,'id','id_article');
     
      }
          
}
