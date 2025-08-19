<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class returne extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'date_e',
        'date_d',
        'id_article',
        'obs',
    ];
}
