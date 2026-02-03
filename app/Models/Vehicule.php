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

    // Relation many-to-many avec les affectations via la table pivot
    public function affectation()
    {
        return $this->belongsToMany(Affectation::class, 'affectation_vehicule', 'vehicule_id', 'affectation_id')->withTimestamps();
    }

    // Relation many-to-many pour les affectations actives
    public function affectationActive()
    {
        return $this->belongsToMany(Affectation::class, 'affectation_vehicule', 'vehicule_id', 'affectation_id')
            ->where('is_active', true)
            ->withTimestamps();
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
