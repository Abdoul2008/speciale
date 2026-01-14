<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonArme extends Model
{
    use HasFactory;
    protected $table = 'bon_arme';
    protected $fillable = [
        'arme_id',
        'is_active',
        'bon_armema_id',
        'date_bonarme',
    ];

        public function bonarmema()
    {
        return $this->belongsTo(BonArmema::class);
    }

    public function arme()
    {
        return $this->belongsTo(Arme::class, 'arme_id');
    }
}
