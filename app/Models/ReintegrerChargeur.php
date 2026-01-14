<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReintegrerChargeur extends Model
{
    use HasFactory;
    protected $fillable = [
        'affectarme_id',
        'chargeur_id',
        'quantite',
        'date_reintegration',
        'observation',
        'created_by',
    ];

    public function chargeur()
    {
        return $this->belongsTo(Chargeur::class);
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
