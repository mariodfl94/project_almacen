<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class restrict_delivery extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'cargo',
        'article',
        //'cant_min',
        'cant_max',
        'diario',
    ];
}
