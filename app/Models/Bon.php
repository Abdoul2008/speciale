<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Bon extends Model
{
    use HasFactory;
    protected $fillable = [
        'vehicule_id',
        'service_id',
        'user_id',
        'quant_bon',
        'libelle_bon',
        'serv_bon',
        'inco_bon',
        'name_bon',
        'etat_bon',
        'date_bon',
        'obs_bon',
        'autre_bon',
    ];

    protected $casts = [
        'date_bon' => 'date',
        'quant_bon' => 'decimal:2',
        ];
 public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
 

    public function vehicules()
{
    return $this->belongsToMany(Vehicule::class, 'bon_vehicule')
                ->withPivot('principal')
                ->withTimestamps();
}

        public function vehicule()
    {
        return $this->hasMany(Vehicule::class); // ou belongsToMany selon la relation
    }
public function service()
    {
        return $this->belongsTo(Service::class);
    }

}
