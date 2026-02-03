<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Affectation extends Model
{
    use HasFactory;
    protected $fillable = [
        'date_affect',
        'observe_affect',
        'service_id',
        'user_id',
        'date_reint',
        'autre',
        'is_active',
    ];

    public function services()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    // Relation many-to-many avec les véhicules via la table pivot
    public function vehicules()
    {
        return $this->belongsToMany(Vehicule::class, 'affectation_vehicule', 'affectation_id', 'vehicule_id')->withTimestamps();
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
