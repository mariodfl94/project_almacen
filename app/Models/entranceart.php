<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class entranceart extends Model
{
  use HasFactory;
  protected $fillable = [
    'id',
    'date',
    'time',
    'amount',
    'id_area',
    'id_article',
    'description'

  ];
  public function article()
  {
    return $this->hasOne(article::class, 'id', 'id_article');

  }
  public function area()
  {
    return $this->hasOne(area::class, 'id', 'id_area');

  }

}
