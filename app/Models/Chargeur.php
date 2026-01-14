<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chargeur extends Model
{
    use HasFactory;

        protected $fillable = [
        'materiau',
        'capacite',
        'etat',
        'date_aqui',
        'quant_chargeur',
        'calibre_id',
        'service_id',
        'observe_chargeur',
        'autre',
        'created_by',
        'updated_by',
    ];

    protected $dates = [
        'date_aqui',
    ];
    protected $casts = [
        'date_aqui' => 'date',  // Ou 'datetime' si tu as heure aussi
    ];
    // Relations

    public function calibre()
    {
        return $this->belongsTo(Calibre::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
        public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
        public function approvisionchargeur()
    {
        return $this->hasMany(ApprovisionChargeur::class);
    }
        public function reintegrations()
    {
        return $this->hasMany(ReintegrerChargeur::class);
    }
}
