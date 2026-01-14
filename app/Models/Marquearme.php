<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Marquearme extends Model
{
    use HasFactory;
    protected $fillable = [
        'nomMarquearme',
        'obsMarquearme',
    ];
}
