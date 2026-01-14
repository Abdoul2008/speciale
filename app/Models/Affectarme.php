<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Affectarme extends Model
{
    use HasFactory;
    protected $fillable = [
        'ordre',
        'inco_affect',
        'nom_prenomaffect',
        'service_affect',
        'date_affect',
        'obs_affect',
        'grade_id',
        'created_by',
        'updated_by',
    ];

    /**
     * Relations
     */

    // Relation avec le grade
    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function affectarm()
    {
        return $this->hasMany(AffectArm::class);
    }

        public function affectchargeur()
    {
        return $this->hasMany(AffectChargeur::class);
    }

    public function affectmunition()
    {
        return $this->hasMany(Affectmunition::class);
    }

    public function affectspecifique()
    {
        return $this->hasMany(AffectSpecifique::class);
    }
        public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
        public function armes()
    {
        return $this->belongsToMany(Arme::class, 'affect_arms', 'affectarme_id', 'arme_id')->withTimestamps();
    }
        public function munitions()
    {
        return $this->belongsToMany(Munition::class, 'affect_munitions', 'affectarme_id', 'munition_id')
                            ->withPivot('quant_reelmunition')
                            ->withTimestamps();

    }

    public function materielspecifiques()
    {
        return $this->belongsToMany(MaterielSpecifique::class, 'affect_specifiques', 'affectarme_id', 'materielspecifique_id')->withTimestamps();
    }

    public function chargeurs()
    {
        return $this->belongsToMany(Chargeur::class, 'affect_chargeurs', 'affectarme_id', 'chargeur_id')
                        ->withPivot('quant_affectchargeur')
                        ->withTimestamps();
    }

    // public function munitions()
    // {
    //     return $this->belongsToMany(Munition::class, 'affect_munitions', 'affectarme_id', 'munition_id', 'munition_compte_id')
    //                     ->withPivot('quant_reelmunition')
    //                     ->withTimestamps();
    // }

    public function reintegrationsArmes()
    {
        return $this->hasMany(ReintegrerArme::class);
    }

    public function reintegrationsChargeurs()
    {
        return $this->hasMany(ReintegrerChargeur::class);
    }

    public function reintegrationsMunitions()
    {
        return $this->hasMany(ReintegrerMunition::class);
    }

    public function reintegrationsSpecifiques()
    {
        return $this->hasMany(ReintegrerSpecifique::class);
    }





    // Relations normales








}
