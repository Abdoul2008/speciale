<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BonArmema extends Model
{
    use HasFactory;
    protected $fillable = [
        'ordre',
        'service_id',
        'nom',
        'prenom',
        'inco',
        'grade_id',
        'motif',
        'date_bon',
        'observation',
        'created_by',
        'updated_by',
    ];
    protected $casts = [
        'date_bon' => 'datetime',
    ];
    // Relations
    public function bonArmes() {
        return $this->hasMany(BonArme::class, 'bon_armema_id')->with('arme');
    }

    public function bonChargeurs() {
        return $this->hasMany(BonChargeur::class, 'bon_armema_id')->with('chargeur');
    }

    public function bonMunitions() {
        return $this->hasMany(BonMunition::class, 'bon_armema_id')->with('munition');
    }

    public function bonSpecifiques() {
        return $this->hasMany(BonSpecifique::class, 'bon_armema_id')->with('materielspecifique');
    }

    public function bonAccessoires() {
        return $this->hasMany(BonAccessoire::class, 'bon_armema_id')->with('accessoire');
    }

    public function materielspecifique()
    {
        return $this->belongsToMany(Materielspecifique::class,  'bon_armema_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
    public function isActive()
    {
        // Vérifier si tous les matériels liés sont actifs
        return $this->bonArmes()->where('is_active', true)->exists() ||
            $this->bonSpecifiques()->where('is_active', true)->exists() ||
            $this->bonChargeurs()->where('is_active', true)->exists() ||
            $this->bonMunitions()->where('is_active', true)->exists() ||
            $this->bonAccessoires()->where('is_active', true)->exists();
    }
    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by','service_id');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

        public function arme()
    {
        return $this->hasMany(Arme::class); // ou belongsToMany selon la relation
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function armes()
    {
        return $this->belongsToMany(Arme::class, 'bon_arme', 'bon_armema_id', 'arme_id')
                    ->withTimestamps();
    }

    // Relation avec Matériel spécifique (table pivot bon_materielspecifique)
    public function materielspecifiques()
    {
        return $this->belongsToMany(MaterielSpecifique::class, 'bon_specifique', 'bon_armema_id', 'materielspecifique_id')
                    ->withTimestamps();
    }

    // Relation avec Chargeurs (table pivot bon_chargeurs, avec champ supplémentaire quant_bonchargeur)
    public function chargeurs()
    {
        return $this->belongsToMany(Chargeur::class, 'bon_chargeur', 'bon_armema_id', 'chargeur_id')
                    ->withPivot('quant_bonchargeur') // pour accéder au champ pivot
                    ->withTimestamps();
    }

    // Relation avec Munitions (table pivot bon_munitions)
    public function munitions()
    {
        return $this->belongsToMany(Munition::class, 'bon_munition', 'bon_armema_id', 'munition_id')
                    ->withPivot('munition_compte_id', 'quant_bonmunition')  // <- important !
                    ->withTimestamps();
    }
}
