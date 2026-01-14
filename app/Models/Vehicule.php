<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicule extends Model
{
    use HasFactory;
    protected $fillable = [
        'numero_chassis',
        'immatriculation',
        'date_manufacture',
        'etat',
        'couleur',
        'provenance',
        'observation',
        'modele_id',
        'marque_id',
        'type_id',
        'service_id',
        'photo',
    ];

    public function services()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

        public function modeles()
    {
        return $this->belongsTo(Modele::class, 'modele_id');
    }
        public function marques()
    {
        return $this->belongsTo(Marque::class, 'marque_id');
    }
        public function types()
    {
        return $this->belongsTo(Type::class, 'type_id');
    }

       public function maintenance()
    {
        return $this->hasMany(Maintenance::class);
    }
                public function affectation()
    {
        return $this->hasMany(Affectation::class);
    }

    public function affectationActive()
{
    return $this->hasOne(Affectation::class)->where('is_active', true);
}

public function bon()
{
    return $this->hasMany(Bon::class);
}
   public function bons()
{
    return $this->belongsToMany(Bon::class, 'bon_vehicule');
} 
public function bonsEnAttente()
{
    return $this->belongsToMany(Bon::class, 'bon_vehicule', 'vehicule_id', 'bon_id')
                ->where('etat_bon', 'en attente');
}
}
