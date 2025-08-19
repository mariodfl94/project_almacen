<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class deliveryart extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'date_ent',
         'time',
         'id_user',
         'id_article',
         'amount','tipo',
         'date_dev',
         'description'
       
     ];
    public function user(){
        return $this->hasOne(user::class,'id','id_user');
     
      }
      public function article(){
        return $this->hasOne(article::class,'id','id_article');
     
      }
     // protected $date_ent = ['date_ent']; 
      protected $dates = ['created_at:Y-m-d', 'updated_at:Y-m-d','deleted_at:Y-m-d','date_ent:Y-m-d'];
}
