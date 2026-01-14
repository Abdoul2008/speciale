<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonMunition extends Model
{
    use HasFactory;
    protected $table = 'bon_munition';
    protected $fillable = [
        'quant_bonmunition',
        'quant_reelmunition',
        'munition_id',
        'is_active',
        'munition_compte_id',
        'bon_armema_id',
        'date_bonmunition',
    ];

        public function bonarmema()
    {
        return $this->belongsTo(BonArmema::class);
    }

        public function munition()
    {
        return $this->belongsTo(Munition::class, 'munition_id');
    }
}
