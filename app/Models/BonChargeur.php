<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonChargeur extends Model
{
    use HasFactory;
    protected $table = 'bon_chargeur';
    protected $fillable = [
        'chargeur_id',
        'bon_armema_id',
        'is_active',
        'quant_bonchargeur',
        'date_bonchargeur',
    ];

        public function bonarmema()
    {
        return $this->belongsTo(BonArmema::class);
    }

        public function chargeur()
    {
        return $this->belongsTo(Chargeur::class, 'chargeur_id');
    }
}
