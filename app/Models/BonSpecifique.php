<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonSpecifique extends Model
{
    use HasFactory;
    protected $table = 'bon_specifique';
    protected $fillable = [
        'materielspecifique_id',
        'is_active',
        'bon_armema_id',
        'date_bonspecifique',
    ];


        public function bonarmema()
    {
        return $this->belongsTo(BonArmema::class);
    }

        public function materielspecifique()
    {
        return $this->belongsTo(Materielspecifique::class, 'materielspecifique_id');
    }
}
