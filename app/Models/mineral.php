<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class mineral extends Model
{
    use HasFactory;
    protected $fillable = [
        'id',
         'name',
         'sigla',
         'color',
         'description'
        
     ];

    }
