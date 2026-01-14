<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Arme extends Model
{
    use HasFactory;
    protected $fillable=[
        'service_id',
        'numero_serie',
        'photo',
        'categorie_id',
        'marquearme_id',
        'typearme_id',
        'calibre_id',
        'etat',   
        'couleur',
        'provenance',
        'date_creation',    
        'observation',
        'created_by',
        'updated_by',
    ];
    public function bonArmema()
    {
        return $this->belongsTo(BonArmema::class);
    }
     public function bonarmes()
    {
        return $this->hasMany(BonArme::class);
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
    public function services()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
    public function categories()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }
    public function marquearmes()
    {
        return $this->belongsTo(Marquearme::class, 'marquearme_id');
    }
    public function typearmes()
    {
        return $this->belongsTo(TypeArme::class, 'typearme_id');
    }

     public function calibres()
    {
        return $this->belongsTo(Calibre::class, 'calibre_id');
    }

     public function affectationActive()
    {
        return $this->hasOne(Affectation::class)->where('is_active', true);
    }
    public function reintegrations()
    {
        return $this->hasMany(ReintegrerArme::class);
    }

    
}
