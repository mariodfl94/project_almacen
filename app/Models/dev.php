<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class dev extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'date_dev',
        'id_delivery',
        'description',
    ];

    public function deliveryart(){
        return $this->hasOne(deliveryart::class,'id','id_delivery');
    }  

}
