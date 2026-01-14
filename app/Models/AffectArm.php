<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffectArm extends Model
{
    use HasFactory;
        protected $fillable = [
        'arme_id',
        'affectarme_id',
        'date_affectarms',
    ];

    /**
     * Relations
     */

    // Relation avec le Affectarme
    public function affectarme()
    {
        return $this->belongsTo(Affectarme::class);
    }

    public function arme()
    {
        return $this->belongsTo(Arme::class, 'arme_id');
    }
}
