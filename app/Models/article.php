<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
class article extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
         'name',
         'price',
         'stock',
         'cant_max',
         'id_area',
         'id_status',
         'id_brand',
         'id_category',
         'description',
     ];

      public function add_stock($stock){

        $this->increment('stock',$stock);
      }

      public function substract_stock($amount){
        $this->decrement('stock',$amount);
        /* $this->update([
          'stock'=>DB::raw('stock - $amount')
        ]);*/
      }

     public function area(){
        return $this->hasOne(area::class,'id','id_area');
     
      }
      public function status(){
        return $this->belongsToMany(status::class,'id_status','id');
     
      }
      public function brand(){
        return $this->hasOne(brand::class,'id','id_brand');
     
      }
      public function category(){
        return $this->hasOne(category::class,'id','id_category');
     
      }

      public function tool(){
        return $this->hasOne(tool::class,'id','id_article');
     
      }
}
