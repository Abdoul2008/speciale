<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_serie',
        'designation',
        'marque',
        'modele',
        'date_acquisition',
        'etat',
        'photo',
        'type_transmission_id',
        'service_id',
        'couleur',
        'provenance',
        'user_id',
        'observation'
    ];

    public function typeTransmission()
    {
        return $this->belongsTo(TypeTransmission::class, 'type_transmission_id');
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function services()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function caracteristique()
    {
        return $this->hasOne(CaracteristiqueTransmission::class);
    }

    public function maintenances()
    {
        return $this->hasMany(MaintenanceTransmission::class);
    }

    public function affectations()
    {
        return $this->hasMany(AffectationTransmission::class);
    }

    public function affectationActive()
    {
        return $this->hasOne(AffectationTransmission::class)->where('is_active', true);
    }
}
