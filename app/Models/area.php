<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\store;

class area extends Model
{
  use HasFactory;
  protected $fillable = [
    'id',
    'area',
    'cant_max',
    'cant_total',
    'id_almacen',
    'description',
  ];
  //  public $timestamps = false; 
  public function store()
  {
    return $this->hasOne(store::class, 'id', 'id_almacen');

  }


}
