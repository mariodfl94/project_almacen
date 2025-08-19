<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'elaboration',
        'vencity',
        'extend',
        'group',


    ];
    protected $dates = [
        'vencity',
    ];
    public function article()
    {
        return $this->hasOne(article::class, 'id', 'id_article');

    }
}
