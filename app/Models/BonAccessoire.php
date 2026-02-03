<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonAccessoire extends Model
{
    use HasFactory;

    protected $fillable = [
        'bon_armema_id',
        'accessoire_id',
        'quant_bonaccessoire',
        'is_active',
        'date_bonaccessoire',
    ];

    protected $casts = [
        'date_bonaccessoire' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function bonarmema()
    {
        return $this->belongsTo(BonArmema::class);
    }

    public function accessoire()
    {
        return $this->belongsTo(Accessoire::class);
    }
}
