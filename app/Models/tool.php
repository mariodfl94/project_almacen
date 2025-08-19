<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tool extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'medida',
        'codigo',
        'material',
        'id_article',


    ];
    public function article()
    {
        return $this->hasOne(article::class, 'id', 'id_article');

    }
}
