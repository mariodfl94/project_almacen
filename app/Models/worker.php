<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class worker extends Model
{
    use HasFactory;
    protected $fillable = [
        'ci',
        'name',
        'surname',
        'sueldo',
        'cargo',
        'comunity',
        'address', 
        'contacts'
    ];
}
