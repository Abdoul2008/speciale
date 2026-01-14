<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffectMunition extends Model
{
    use HasFactory;
    protected $fillable = [
        'quant_affectmunition',
        'quant_reelmunition',
        'munition_id',
        'munition_compte_id',
        'affectarme_id',
        'date_affectmunition',
    ];

    /**
     * Relations
     */

    // Relation avec le Affectarme
    public function affectarme()
    {
        return $this->belongsTo(Affectarme::class);
    }

            public function munition()
    {
        return $this->belongsTo(Munition::class, 'munition_id');
    }
}
