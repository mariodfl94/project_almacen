<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class restrict_entrance extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'article',
        'cant_min',
        'cant_max',
    ];
}
