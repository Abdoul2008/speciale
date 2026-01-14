<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AffectSpecifique extends Model
{
    use HasFactory;
        protected $fillable = [
        'materielspecifique_id',
        'affectarme_id',
        'date_affectspecifique',
    ];

    /**
     * Relations
     */

    // Relation avec le Affectarme
    public function affectarme()
    {
        return $this->belongsTo(Affectarme::class);
    }

        public function materielspecifique()
    {
        return $this->belongsTo(Materielspecifique::class, 'materielspecifique_id');
    }
}
