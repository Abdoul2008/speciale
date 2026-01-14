<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReintegrerSpecifique extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'affectarme_id',
        'materielspecifique_id',
        'quantite', // facultatif selon ta logique
        'date_reintegration',
        'observation',
        'created_by',
    ];

    public function materielSpecifique()
    {
        return $this->belongsTo(MaterielSpecifique::class, 'materielspecifique_id');
    }

    public function affectarme()
    {
        return $this->belongsTo(Affectarme::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
