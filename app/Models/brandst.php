<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class brandst extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
        'brand',
        'area'
];
}
