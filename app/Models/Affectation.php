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
        'vehicule_id',
        'service_id',
        'user_id',
        'date_reint',
        'autre',
    ];

        public function services()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
    public function vehicules()
    {
        return $this->belongsTo(Vehicule::class, 'vehicule_id');
    }
        public function users()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
