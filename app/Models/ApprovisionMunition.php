<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApprovisionMunition extends Model
{
    use HasFactory;

        protected $fillable=[
        'munition_id',
        'date_approve',
        'quant_approve',
        'obs_approve',
        'created_by',
    ];

        public function munition()
    {
        return $this->belongsTo(Munition::class, 'munition_id');
    }
        public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
