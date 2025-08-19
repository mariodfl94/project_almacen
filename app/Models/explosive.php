<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class explosive extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'unidad',
        'vencity',
        'id_article'

    ];
    public function article()
    {
        return $this->hasOne(article::class, 'id', 'id_article');

    }
}
