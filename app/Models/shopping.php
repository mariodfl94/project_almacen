<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class shopping extends Model
{
  use HasFactory;
  protected $fillable = [
    'id',
    'article',
    'date',
    'amount',
    'cost_un',
    'cost_to',
    'id_provider',
    'description',
  ];

  public function article()
  {
    return $this->hasOne(article::class, 'id', 'id_article');

  }
  public function provider()
  {
    return $this->hasOne(provider::class, 'id', 'id_provider');

  }
  public function update_stock($id, $amount)
  {
    $article = article::find($id);
    $article->add_stock($amount);
  }
}
